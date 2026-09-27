<?php

namespace App\Services;

use App\Models\Agreement;
use App\Models\AgreementHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AgreementService
{
    public function calculateDuration(Carbon|string|null $startDate, Carbon|string|null $endDate): ?int
    {
        if ($startDate === null || $endDate === null) {
            return null;
        }

        $start = $startDate instanceof Carbon ? $startDate : Carbon::parse($startDate);
        $end = $endDate instanceof Carbon ? $endDate : Carbon::parse($endDate);

        return max(0, $start->diffInDays($end) + 1);
    }

    public function resolveStatus(string $status, ?Carbon $endDate = null): string
    {
        if ($status !== 'draft') {
            return $status;
        }

        if ($endDate === null) {
            return 'draft';
        }

        $today = now()->startOfDay();

        if ($endDate->lessThan($today)) {
            return 'expired';
        }

        if ($endDate->diffInDays($today) <= 30) {
            return 'expiring_soon';
        }

        return 'active';
    }

    public function syncExpiryState(Agreement $agreement): void
    {
        $today = now()->startOfDay();
        $end = $agreement->end_date ? Carbon::parse($agreement->end_date) : null;

        if ($agreement->status === 'terminated') {
            return;
        }

        if ($end === null) {
            return;
        }

        $agreement->expiry_date = $end->toDateString();

        if ($end->lt($today)) {
            $agreement->status = 'expired';
        } elseif ($end->diffInDays($today) <= 30) {
            $agreement->status = 'expiring_soon';
        } elseif ($agreement->status === 'draft') {
            $agreement->status = 'active';
        }

        $agreement->save();
    }

    public function storeDocument($file, ?string $folder = 'agreements'): ?string
    {
        if ($file === null || ! $file->isValid()) {
            return null;
        }

        $filename = $file->getClientOriginalName();
        $path = $file->storeAs($folder, $this->buildUniqueFileName($filename), 'public');

        return $path ?: null;
    }

    protected function buildUniqueFileName(string $filename): string
    {
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $basename = pathinfo($filename, PATHINFO_FILENAME);

        return sprintf('%s-%s.%s', preg_replace('/[^A-Za-z0-9_-]+/', '-', $basename), now()->format('YmdHis'), $extension);
    }

    public function logHistory(Agreement $agreement, string $eventType, string $message, ?string $oldStatus = null, ?string $newStatus = null, array $metadata = []): void
    {
        AgreementHistory::create([
            'agreement_id' => $agreement->id,
            'user_id' => Auth::id(),
            'event_type' => $eventType,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'message' => $message,
            'metadata' => $metadata,
        ]);
    }

    public function getDocumentUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }
}
