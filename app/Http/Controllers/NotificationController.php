<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'type' => 'nullable|in:all,bulletin,comment,activity,file,post,article,opinion,work,video',
            'read' => 'nullable|in:all,unread,read',
        ]);

        $user = auth()->user();
        $type = $request->string('type')->toString();
        $read = $request->string('read')->toString();

        $notifications = $user->notifications();

        if ($type && $type !== 'all') {
            $notifications->where('data->resource_type', $type);
        }

        if ($read === 'unread') {
            $notifications->whereNull('read_at');
        } elseif ($read === 'read') {
            $notifications->whereNotNull('read_at');
        }

        $notifications = $notifications->latest()->paginate(8)->withQueryString();
        $preferences = $this->preferences($user);

        return view('swiftfox.notifications.index', compact('notifications', 'preferences', 'type', 'read'));
    }

    public function readAll()
    {
        $user = auth()->user();

        $user->unreadNotifications->markAsRead();

        return back()->with('status', '所有通知已標記為已讀');
    }

    public function read(Request $request, string $notification)
    {
        $databaseNotification = auth()->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $databaseNotification->markAsRead();

        $url = $databaseNotification->data['url'] ?? null;

        return $url ? redirect($url) : back();
    }

    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'email_enabled' => 'nullable|boolean',
            'browser_enabled' => 'nullable|boolean',
            'types' => 'nullable|array',
            'types.*' => 'in:bulletin,comment,activity,file,post,article,opinion,work,video',
        ]);

        $user = auth()->user();
        $user->notification_preferences = [
            'email_enabled' => $request->boolean('email_enabled'),
            'browser_enabled' => $request->boolean('browser_enabled'),
            'types' => array_values(array_unique($validated['types'] ?? [])),
        ];
        $user->save();

        return back()->with('status', '通知偏好已更新');
    }

    private function preferences($user): array
    {
        return array_replace([
            'email_enabled' => false,
            'browser_enabled' => true,
            'types' => ['bulletin', 'comment', 'activity', 'file', 'post', 'article', 'opinion', 'work', 'video'],
        ], $user->notification_preferences ?? []);
    }
}
