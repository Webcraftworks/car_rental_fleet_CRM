<?php

namespace App\Http\Controllers;

use App\Models\CrmNotification;
use App\Services\CrmNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request, CrmNotificationService $notificationService): JsonResponse
    {
        $notificationService->syncForUser($request->user());
        $notifications = $request->user()->crmNotifications()->latest()->limit(6)->get();

        return response()->json([
            'success' => true,
            'unread_count' => $request->user()->crmNotifications()->whereNull('read_at')->count(),
            'notifications' => $notifications->map(fn (CrmNotification $notification) => [
                'id' => $notification->id,
                'title' => $notification->title,
                'message' => $notification->message,
                'link' => $notification->link,
                'read' => $notification->read_at !== null,
                'created_at' => $notification->created_at?->diffForHumans(),
            ]),
        ]);
    }

    public function page(Request $request, CrmNotificationService $notificationService): View
    {
        $notificationService->syncForUser($request->user());
        $notifications = $request->user()->crmNotifications()->latest()->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function read(Request $request, CrmNotification $notification): JsonResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 404);
        $notification->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function readAll(Request $request): JsonResponse
    {
        $request->user()->crmNotifications()->whereNull('read_at')->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }
}
