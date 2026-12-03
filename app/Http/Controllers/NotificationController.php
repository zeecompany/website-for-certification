<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Full paginated notification history.
     */
    public function index(Request $request): View
    {
        $notifications = DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $request->user()->id)
            ->latest('created_at')
            ->paginate(20);

        $items = collect($notifications->items())->map(function ($row) {
            $data = json_decode($row->data, true) ?: [];

            return (object) [
                'id' => $row->id,
                'title' => $data['title'] ?? 'Notification',
                'message' => $data['message'] ?? '',
                'url' => $data['url'] ?? null,
                'read' => $row->read_at !== null,
                'created_at' => \Illuminate\Support\Carbon::parse($row->created_at),
            ];
        });

        $unread = DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $request->user()->id)
            ->whereNull('read_at')
            ->count();

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $notifications->total(),
            $notifications->perPage(),
            $notifications->currentPage(),
            $notifications->getRouteParams(),
        );

        return view('notifications.index', [
            'notifications' => $paginator,
            'unread' => $unread,
        ]);
    }
    /**
     * Recent in-app notifications for the signed-in user (bell dropdown).
     */
    public function recent(Request $request): JsonResponse
    {
        $rows = DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $request->user()->id)
            ->latest('created_at')
            ->limit(10)
            ->get()
            ->map(function ($row) {
                $data = json_decode($row->data, true) ?: [];

                return [
                    'id' => $row->id,
                    'title' => $data['title'] ?? 'Notification',
                    'message' => $data['message'] ?? '',
                    'url' => $data['url'] ?? null,
                    'read' => $row->read_at !== null,
                    'created_at' => \Illuminate\Support\Carbon::parse($row->created_at)->diffForHumans(),
                ];
            });

        $unread = DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $request->user()->id)
            ->whereNull('read_at')
            ->count();

        return response()->json(['notifications' => $rows, 'unread' => $unread]);
    }

    public function read(Request $request, string $id): RedirectResponse
    {
        DB::table('notifications')
            ->where('id', $id)
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $request->user()->id)
            ->update(['read_at' => now()]);

        // Optional same-origin redirect target (open-redirect safe).
        $url = (string) $request->input('url', '');

        if ($url !== '' && str_starts_with($url, rtrim(url('/'), '/').'/')) {
            return redirect()->to($url);
        }

        return back();
    }

    public function readAll(Request $request): RedirectResponse
    {
        DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}