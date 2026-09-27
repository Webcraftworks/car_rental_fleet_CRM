<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCrmSettingsRequest;
use App\Services\CrmSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(protected CrmSettingsService $settings) {}

    public function index(): View
    {
        abort_unless(auth()->user()->can('permission', 'settings.manage'), 403);
        return view('settings.index', ['settings' => $this->settings->all()]);
    }

    public function update(StoreCrmSettingsRequest $request): RedirectResponse|JsonResponse
    {
        $values = $request->validated();
        foreach (['logo', 'favicon'] as $imageKey) {
            if ($request->hasFile($imageKey)) {
                $oldPath = $this->settings->get($imageKey.'_path');
                $path = $request->file($imageKey)->store('settings', 'public');
                $values[$imageKey.'_path'] = $path;
                if ($oldPath) Storage::disk('public')->delete($oldPath);
            }
            unset($values[$imageKey]);
        }
        $this->settings->put($values);
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Settings updated successfully.']);
        }
        return redirect()->route('settings.index')->with('success', 'Settings updated successfully.');
    }
}
