<?php

namespace App\Http\Controllers;

use App\Http\Requests\Agreement\StoreAgreementRequest;
use App\Http\Requests\Agreement\UpdateAgreementRequest;
use App\Models\Agreement;
use App\Models\Owner;
use App\Services\AgreementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AgreementController extends Controller
{
    public function __construct(
        protected AgreementService $agreementService
    ) {}

    public function index(Request $request): View
    {
        abort_unless(
            $request->user()->can('permission', 'agreements.view'),
            403
        );

        $owners = Owner::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'owner_series']);

        return view('agreements.index', compact('owners'));
    }

    public function list(Request $request): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'agreements.view'),
            403
        );

        $query = Agreement::query()
            ->with(['owner:id,name']);

        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('agreement_series', 'like', "%{$search}%")
                    ->orWhere('vehicle_reference', 'like', "%{$search}%")
                    ->orWhere('terms', 'like', "%{$search}%")
                    ->orWhereHas('owner', function ($ownerQuery) use ($search) {
                        $ownerQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $ownerId = $request->input('owner_id');
        if ($ownerId !== null && $ownerId !== '') {
            $query->where('owner_id', $ownerId);
        }

        $status = $request->input('status');
        if (in_array($status, ['draft', 'active', 'expiring_soon', 'expired', 'terminated'], true)) {
            $query->where('status', $status);
        }

        $dateFrom = $request->input('date_from');
        if ($dateFrom !== null && $dateFrom !== '') {
            $query->whereDate('start_date', '>=', $dateFrom);
        }

        $dateTo = $request->input('date_to');
        if ($dateTo !== null && $dateTo !== '') {
            $query->whereDate('end_date', '<=', $dateTo);
        }

        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [10, 25, 50], true)) {
            $perPage = 10;
        }

        $agreements = $query
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view('agreements.partials.table', compact('agreements'))->render(),
            'pagination' => view('agreements.partials.pagination', compact('agreements'))->render(),
            'meta' => [
                'current_page' => $agreements->currentPage(),
                'last_page' => $agreements->lastPage(),
                'total' => $agreements->total(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless(
            $request->user()->can('permission', 'agreements.create'),
            403
        );

        $owners = Owner::query()->orderBy('name')->get(['id', 'name', 'owner_series']);

        return view('agreements.form', [
            'agreement' => null,
            'agreementSeries' => $this->agreementSeriesForId((int) Agreement::withTrashed()->max('id') + 1),
            'owners' => $owners,
            'isEdit' => false,
        ]);
    }

    public function show(Request $request, Agreement $agreement): View
    {
        abort_unless(
            $request->user()->can('permission', 'agreements.view'),
            403
        );

        $agreement->load(['owner', 'payments', 'histories.user', 'documents']);

        return view('agreements.show', compact('agreement'));
    }

    public function store(StoreAgreementRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $agreement = DB::transaction(function () use ($validated, $request) {
            $duration = $this->agreementService->calculateDuration($validated['start_date'] ?? null, $validated['end_date'] ?? null);

            $documentPath = null;
            $documentName = null;

            if ($request->hasFile('document')) {
                $documentPath = $this->agreementService->storeDocument($request->file('document'));
                $documentName = $request->file('document')->getClientOriginalName();
            }

            $agreement = Agreement::create([
                'owner_id' => $validated['owner_id'] ?? null,
                'vehicle_id' => $validated['vehicle_id'] ?? null,
                'vehicle_reference' => $validated['vehicle_reference'] ?? null,
                'agreement_series' => null,
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
                'duration_days' => $duration,
                'monthly_rent' => $validated['monthly_rent'] ?? 0,
                'payment_due_day' => $validated['payment_due_day'] ?? 1,
                'security_deposit' => $validated['security_deposit'] ?? 0,
                'status' => $validated['status'] ?? 'draft',
                'renewal_option' => $validated['renewal_option'] ?? 'none',
                'renewal_active' => in_array($validated['renewal_option'] ?? 'none', ['auto_renewal', 'manual_review'], true),
                'expiry_date' => $validated['end_date'] ?? null,
                'terms' => $validated['terms'] ?? null,
                'document_path' => $documentPath,
                'document_name' => $documentName,
                'notes' => $validated['notes'] ?? null,
            ]);

            $agreement->update([
                'agreement_series' => $this->agreementSeriesForId($agreement->id),
            ]);

            $this->storeAdditionalDocuments($agreement, $request);

            $this->agreementService->logHistory(
                $agreement,
                'created',
                'Agreement created.',
                null,
                $agreement->status,
                ['reference' => $agreement->agreement_series]
            );

            return $agreement;
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Agreement created successfully.',
                'agreement_id' => $agreement->id,
            ], 201);
        }

        return redirect()->route('agreements.index')->with('success', 'Agreement created successfully.');
    }

    public function edit(Request $request, Agreement $agreement): View
    {
        abort_unless(
            $request->user()->can('permission', 'agreements.edit'),
            403
        );

        $owners = Owner::query()->orderBy('name')->get(['id', 'name', 'owner_series']);
        $agreement->load('documents');

        return view('agreements.form', [
            'agreement' => $agreement,
            'owners' => $owners,
            'isEdit' => true,
        ]);
    }

    public function update(UpdateAgreementRequest $request, Agreement $agreement): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request, $agreement) {
            $documentPath = $agreement->document_path;
            $documentName = $agreement->document_name;

            if ($request->hasFile('document')) {
                $documentPath = $this->agreementService->storeDocument($request->file('document'));
                $documentName = $request->file('document')->getClientOriginalName();
            }

            $duration = $this->agreementService->calculateDuration($validated['start_date'] ?? null, $validated['end_date'] ?? null);

            $data = array_merge($agreement->only([
                'owner_id',
                'vehicle_id',
                'vehicle_reference',
                'agreement_series',
                'start_date',
                'end_date',
                'monthly_rent',
                'payment_due_day',
                'security_deposit',
                'status',
                'renewal_option',
                'terms',
                'notes',
            ]), $validated);

            $agreement->update(array_merge($data, [
                'duration_days' => $duration,
                'monthly_rent' => $data['monthly_rent'] ?? 0,
                'payment_due_day' => $data['payment_due_day'] ?? 1,
                'security_deposit' => $data['security_deposit'] ?? 0,
                'status' => $data['status'] ?? 'draft',
                'renewal_option' => $data['renewal_option'] ?? 'none',
                'renewal_active' => in_array($data['renewal_option'] ?? 'none', ['auto_renewal', 'manual_review'], true),
                'expiry_date' => $data['end_date'] ?? null,
                'document_path' => $documentPath,
                'document_name' => $documentName,
            ]));

            $this->storeAdditionalDocuments($agreement, $request);

            $this->agreementService->logHistory(
                $agreement,
                'updated',
                'Agreement updated.',
                null,
                $agreement->status,
                ['reference' => $agreement->agreement_series]
            );
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Agreement updated successfully.',
            ]);
        }

        return redirect()->route('agreements.index')->with('success', 'Agreement updated successfully.');
    }

    public function destroy(Request $request, Agreement $agreement): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'agreements.delete'),
            403
        );

        $agreement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Agreement deleted successfully.',
            'agreement_id' => $agreement->id,
        ]);
    }

    public function status(Request $request, Agreement $agreement): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'agreements.edit'),
            403
        );

        $validated = $request->validate([
            'status' => ['required', Rule::in(['draft', 'active', 'expiring_soon', 'expired', 'terminated'])],
        ]);

        $oldStatus = $agreement->status;
        $agreement->update([
            'status' => $validated['status'],
        ]);

        $this->agreementService->logHistory(
            $agreement,
            'status_changed',
            'Agreement status updated.',
            $oldStatus,
            $validated['status'],
            ['status' => $validated['status']]
        );

        return response()->json([
            'success' => true,
            'message' => 'Agreement status updated successfully.',
        ]);
    }

    public function paymentHistory(Request $request, Agreement $agreement): JsonResponse
    {
        abort_unless(
            $request->user()->can('permission', 'agreements.view'),
            403
        );

        return response()->json([
            'success' => true,
            'data' => $agreement->payments()->latest()->get(),
        ]);
    }

    private function agreementSeriesForId(int $agreementId): string
    {
        $series = $agreementId;

        do {
            $agreementSeries = sprintf('AGR-%s-%03d', now()->year, $series++);
        } while (Agreement::withTrashed()->where('agreement_series', $agreementSeries)->exists());

        return $agreementSeries;
    }

    private function storeAdditionalDocuments(Agreement $agreement, Request $request): void
    {
        foreach ((array) $request->file('documents', []) as $file) {
            $documentPath = $this->agreementService->storeDocument($file);

            if ($documentPath === null) {
                continue;
            }

            $agreement->documents()->create([
                'document_path' => $documentPath,
                'document_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }
}
