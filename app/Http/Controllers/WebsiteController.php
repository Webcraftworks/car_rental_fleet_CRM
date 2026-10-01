<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function index(): View
    {
        $featuredCars = $this->availableVehiclesQuery()
            ->latest('id')
            ->limit(4)
            ->get();

        $this->filterMissingImages($featuredCars);

        return view('website.index', compact('featuredCars'));
    }

    public function cars(): View
    {
        $vehicles = $this->availableVehiclesQuery()
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $this->filterMissingImages($vehicles->getCollection());

        return view('website.cars', compact('vehicles'));
    }

    private function availableVehiclesQuery(): Builder
    {
        return Vehicle::query()
            ->select([
                'id', 'name', 'make', 'model', 'variant', 'year', 'fuel_type',
                'seating_capacity', 'category', 'daily_rate',
            ])
            ->where('status', 'available')
            ->with(['images' => fn ($query) => $query->select(['id', 'vehicle_id', 'path'])]);
    }

    private function filterMissingImages(Collection $vehicles): void
    {
        $vehicles->each(function (Vehicle $vehicle): void {
            $vehicle->setRelation(
                'images',
                $vehicle->images
                    ->filter(fn ($image) => Storage::disk('public')->exists($image->path))
                    ->values()
            );
        });
    }

    public function about(): View
    {
        return view('website.about');
    }

    public function terms(): View
    {
        return view('website.terms');
    }

    public function privacy(): View
    {
        return view('website.privacy');
    }
}
