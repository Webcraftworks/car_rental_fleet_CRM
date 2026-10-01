<?php

namespace App\Http\Controllers;

use App\Http\Requests\Vehicle\StoreVehicleRequest;
use App\Http\Requests\Vehicle\UpdateVehicleRequest;
use App\Http\Requests\Vehicle\StoreVehicleMaintenanceRequest;
use App\Models\Owner;
use App\Models\Vehicle;
use App\Models\VehicleDocument;
use App\Models\VehicleMaintenance;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'vehicles.view'), 403);

        $owners = Owner::query()->orderBy('name')->get(['id', 'name', 'owner_series']);

        return view('vehicles.index', compact('owners'));
    }

    public function rateList(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'vehicles.view'), 403);

        $vehicles = Vehicle::query()
            ->with('images')
            ->orderByRaw("CASE status WHEN 'available' THEN 1 WHEN 'reserved' THEN 2 WHEN 'rented' THEN 3 WHEN 'maintenance' THEN 4 WHEN 'damaged' THEN 5 ELSE 6 END")
            ->orderBy('name')
            ->get();

        $vehicles->each(function (Vehicle $vehicle): void {
            $vehicle->setRelation(
                'images',
                $vehicle->images
                    ->filter(fn ($image) => Storage::disk('public')->exists($image->path))
                    ->values()
            );
        });

        return view('rate-list.index', compact('vehicles'));
    }

    public function list(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('permission', 'vehicles.view'), 403);

        $query = Vehicle::query()
            ->select([
                'id', 'owner_id', 'name', 'variant', 'category', 'registration_number',
                'make', 'model', 'year', 'fuel_type', 'monthly_owner_rent', 'status',
            ])
            ->with('owner:id,name');
        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function ($vehicleQuery) use ($search) {
                $vehicleQuery
                    ->where('registration_number', 'like', "%{$search}%")
                    ->orWhere('make', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('variant', 'like', "%{$search}%")
                    ->orWhereHas('owner', function ($ownerQuery) use ($search) {
                        $ownerQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $status = $request->input('status');

        if (in_array($status, ['available', 'reserved', 'rented', 'maintenance', 'damaged', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $ownerId = $request->input('owner_id');

        if ($ownerId !== null && $ownerId !== '') {
            $query->where('owner_id', $ownerId);
        }

        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $vehicles = $query->latest('id')->paginate($perPage)->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view('vehicles.partials.table', compact('vehicles'))->render(),
            'pagination' => view('vehicles.partials.pagination', compact('vehicles'))->render(),
            'meta' => [
                'current_page' => $vehicles->currentPage(),
                'last_page' => $vehicles->lastPage(),
                'total' => $vehicles->total(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->can('permission', 'vehicles.create'), 403);

        return view('vehicles.form', [
            'vehicle' => null,
            'owners' => Owner::query()->orderBy('name')->get(['id', 'name', 'owner_series']),
            'isEdit' => false,
        ]);
    }

    public function store(StoreVehicleRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $validated['name'] = trim(($validated['make'] ?? '').' '.($validated['model'] ?? '')) ?: null;
        $validated['status'] = $validated['status'] ?? 'available';
        $validated['monthly_owner_rent'] = $validated['monthly_owner_rent'] ?? 0;
        $validated['daily_rate'] = $validated['daily_rate'] ?? 0;
        $documents = $validated['documents'] ?? [];
        unset($validated['images']);
        unset($validated['documents']);

        $vehicle = DB::transaction(function () use ($validated, $request, $documents) {
            $vehicle = Vehicle::create($validated);
            $this->storeImages($vehicle, $request->file('images', []));
            $this->storeDocuments($vehicle, $documents);

            return $vehicle;
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Vehicle created successfully.',
                'vehicle_id' => $vehicle->id,
            ], 201);
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle created successfully.');
    }

    public function show(Request $request, Vehicle $vehicle): View
    {
        abort_unless($request->user()->can('permission', 'vehicles.view'), 403);

        $vehicle->load(['owner:id,name,email,phone', 'images', 'documents', 'rentals.customer', 'maintenances.user']);
        $vehicle->loadCount('agreements');

        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Request $request, Vehicle $vehicle): View
    {
        abort_unless($request->user()->can('permission', 'vehicles.edit'), 403);

        $vehicle->load(['images', 'documents']);

        return view('vehicles.form', [
            'vehicle' => $vehicle,
            'owners' => Owner::query()->orderBy('name')->get(['id', 'name', 'owner_series']),
            'isEdit' => true,
        ]);
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $make = array_key_exists('make', $validated) ? $validated['make'] : $vehicle->make;
        $model = array_key_exists('model', $validated) ? $validated['model'] : $vehicle->model;
        $validated['name'] = trim(($make ?? '').' '.($model ?? '')) ?: null;
        $validated['status'] = $validated['status'] ?? $vehicle->status ?? 'available';
        $validated['monthly_owner_rent'] = $validated['monthly_owner_rent'] ?? $vehicle->monthly_owner_rent ?? 0;
        $validated['daily_rate'] = $validated['daily_rate'] ?? $vehicle->daily_rate ?? 0;
        $documents = $validated['documents'] ?? [];
        $deleteImageIds = $validated['delete_images'] ?? [];
        $deleteDocumentIds = $validated['delete_documents'] ?? [];
        unset($validated['images']);
        unset($validated['documents']);
        unset($validated['delete_images']);
        unset($validated['delete_documents']);

        DB::transaction(function () use ($vehicle, $validated, $request, $documents, $deleteImageIds, $deleteDocumentIds) {
            $vehicle->update($validated);
            $this->deleteImages($vehicle, $deleteImageIds);
            $this->deleteDocuments($vehicle, $deleteDocumentIds);
            $this->storeImages($vehicle, $request->file('images', []));
            $this->storeDocuments($vehicle, $documents);
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Vehicle updated successfully.',
            ]);
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Request $request, Vehicle $vehicle): JsonResponse
    {
        abort_unless($request->user()->can('permission', 'vehicles.delete'), 403);

        $vehicle->delete();

        return response()->json([
            'success' => true,
            'message' => 'Vehicle deleted successfully.',
            'vehicle_id' => $vehicle->id,
        ]);
    }

    public function status(Request $request, Vehicle $vehicle): JsonResponse
    {
        abort_unless($request->user()->can('permission', 'vehicles.edit'), 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['available', 'reserved', 'rented', 'maintenance', 'damaged', 'inactive'])],
        ]);

        $vehicle->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Vehicle status updated successfully.',
        ]);
    }

    public function showDocument(Request $request, Vehicle $vehicle, VehicleDocument $vehicleDocument): StreamedResponse
    {
        abort_unless($request->user()->can('permission', 'vehicles.view'), 403);
        abort_unless($vehicleDocument->vehicle_id === $vehicle->id, 404);
        abort_unless(Storage::disk('local')->exists($vehicleDocument->path), 404);

        return Storage::disk('local')->response(
            $vehicleDocument->path,
            $vehicleDocument->original_name,
            ['Content-Type' => $vehicleDocument->mime_type ?? 'application/octet-stream']
        );
    }

    public function showMaintenanceDocument(Request $request, Vehicle $vehicle, VehicleMaintenance $maintenance): StreamedResponse
    {
        abort_unless($request->user()->can('permission', 'vehicles.view'), 403);
        abort_unless($maintenance->vehicle_id === $vehicle->id, 404);
        abort_unless($maintenance->document_path && Storage::disk('local')->exists($maintenance->document_path), 404);

        return Storage::disk('local')->response(
            $maintenance->document_path,
            $maintenance->document_name,
            ['Content-Type' => $maintenance->document_mime ?? 'application/octet-stream']
        );
    }

    public function storeMaintenance(StoreVehicleMaintenanceRequest $request, Vehicle $vehicle): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $document = $validated['document'] ?? null;
        unset($validated['document']);

        DB::transaction(function () use ($request, $vehicle, $validated, $document) {
            if ($document) {
                $path = $document->store('vehicles/'.$vehicle->id.'/maintenance', 'local');
                $validated += [
                    'document_path' => $path,
                    'document_name' => $document->getClientOriginalName(),
                    'document_mime' => $document->getMimeType(),
                    'document_size' => $document->getSize(),
                ];
            }
            $validated['user_id'] = $request->user()->id;
            $vehicle->maintenances()->create($validated);
            $this->syncMaintenanceStatus($vehicle);
        });

        return $this->maintenanceResponse($request, $vehicle, 'Maintenance record created successfully.');
    }

    public function updateMaintenance(StoreVehicleMaintenanceRequest $request, Vehicle $vehicle, VehicleMaintenance $maintenance): JsonResponse|RedirectResponse
    {
        abort_unless($maintenance->vehicle_id === $vehicle->id, 404);
        $validated = $request->validated();
        $document = $validated['document'] ?? null;
        unset($validated['document']);

        DB::transaction(function () use ($vehicle, $maintenance, $validated, $document) {
            if ($document) {
                $path = $document->store('vehicles/'.$vehicle->id.'/maintenance', 'local');
                $validated += [
                    'document_path' => $path,
                    'document_name' => $document->getClientOriginalName(),
                    'document_mime' => $document->getMimeType(),
                    'document_size' => $document->getSize(),
                ];
            }
            $maintenance->update($validated);
            $this->syncMaintenanceStatus($vehicle);
        });

        return $this->maintenanceResponse($request, $vehicle, 'Maintenance record updated successfully.');
    }

    public function destroyMaintenance(Request $request, Vehicle $vehicle, VehicleMaintenance $maintenance): JsonResponse
    {
        abort_unless($request->user()->can('permission', 'vehicles.maintenance'), 403);
        abort_unless($maintenance->vehicle_id === $vehicle->id, 404);
        $maintenance->delete();
        $this->syncMaintenanceStatus($vehicle);

        return response()->json(['success' => true, 'message' => 'Maintenance record removed successfully.']);
    }

    private function syncMaintenanceStatus(Vehicle $vehicle): void
    {
        $vehicle->refresh();
        if (in_array($vehicle->status, ['damaged', 'inactive'], true)) {
            return;
        }
        $blocked = $vehicle->maintenances()
            ->whereIn('status', ['scheduled', 'ongoing', 'overdue'])
            ->exists();
        if ($blocked) {
            $vehicle->update(['status' => 'maintenance']);
        } elseif ($vehicle->status === 'maintenance') {
            $vehicle->update(['status' => 'available']);
        }
    }

    private function maintenanceResponse(Request $request, Vehicle $vehicle, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            $vehicle->load('maintenances');
            return response()->json([
                'success' => true,
                'message' => $message,
                'html' => view('vehicles.partials.maintenance-table', compact('vehicle'))->render(),
            ]);
        }
        return redirect()->route('vehicles.show', $vehicle)->with('success', $message);
    }

    /** @param array<int, UploadedFile> $images */
    private function storeImages(Vehicle $vehicle, array $images): void
    {
        foreach ($images as $image) {
            $path = $image->store('vehicles/'.$vehicle->id, 'public');

            if ($path === false) {
                throw new \RuntimeException('Unable to store vehicle image.');
            }

            $vehicle->images()->create([
                'path' => $path,
                'original_name' => $image->getClientOriginalName(),
            ]);
        }
    }

    /** @param array<int, int|string> $imageIds */
    private function deleteImages(Vehicle $vehicle, array $imageIds): void
    {
        if ($imageIds === []) {
            return;
        }

        $paths = $vehicle->images()->whereKey($imageIds)->pluck('path')->all();
        $vehicle->images()->whereKey($imageIds)->delete();

        DB::afterCommit(fn () => Storage::disk('public')->delete($paths));
    }

    /** @param array<int, int|string> $documentIds */
    private function deleteDocuments(Vehicle $vehicle, array $documentIds): void
    {
        if ($documentIds === []) {
            return;
        }

        $paths = $vehicle->documents()->whereKey($documentIds)->pluck('path')->all();
        $vehicle->documents()->whereKey($documentIds)->delete();

        DB::afterCommit(fn () => Storage::disk('local')->delete($paths));
    }

    private function storeDocuments(Vehicle $vehicle, array $documents): void
    {
        foreach ($documents as $document) {
            $file = $document['file'] ?? null;
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store('vehicles/'.$vehicle->id.'/documents', 'local');
            if ($path === false) {
                throw new \RuntimeException('Unable to store vehicle document.');
            }

            $existingPath = $vehicle->documents()
                ->where('document_type', $document['document_type'])
                ->value('path');

            $vehicle->documents()->updateOrCreate(
                ['document_type' => $document['document_type']],
                [
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'expiry_date' => $document['expiry_date'] ?? null,
                ]
            );

            if ($existingPath && $existingPath !== $path) {
                DB::afterCommit(fn () => Storage::disk('local')->delete($existingPath));
            }
        }
    }
}
