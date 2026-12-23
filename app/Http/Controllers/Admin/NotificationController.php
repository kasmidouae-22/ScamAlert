<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Get and validate notification filters.
     */
    private function getFilters(Request $request): array
    {
        $search = $request->query('search', '');

        $search = is_string($search)
            ? trim(substr($search, 0, 100))
            : '';

        $risk = $request->query('risk', 'all');
        $status = $request->query('status', 'all');
        $sort = $request->query('sort', 'newest');

        if (!in_array($risk, ['all', 'high', 'medium', 'low'], true)) {
            $risk = 'all';
        }

        if (!in_array($status, ['all', 'unread', 'read'], true)) {
            $status = 'all';
        }

        if (!in_array($sort, ['newest', 'oldest'], true)) {
            $sort = 'newest';
        }

        return compact('search', 'risk', 'status', 'sort');
    }

    /**
     * Build the filtered notifications query.
     */
    private function buildQuery(array $filters): MorphMany
    {
        $admin = auth()->user();

        $query = $admin->notifications();

        if ($filters['search'] !== '') {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('data->title', 'like', "%{$search}%")
                    ->orWhere('data->message', 'like', "%{$search}%");
            });
        }

        if ($filters['risk'] !== 'all') {
            $query->where('data->risk_level', $filters['risk']);
        }

        if ($filters['status'] === 'unread') {
            $query->whereNull('read_at');
        } elseif ($filters['status'] === 'read') {
            $query->whereNotNull('read_at');
        }

        if ($filters['sort'] === 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        return $query;
    }

    /**
     * Display notifications with search and filters.
     */
    public function index(Request $request): View
    {
        $admin = auth()->user();

        $filters = $this->getFilters($request);

        $notifications = $this->buildQuery($filters)
            ->paginate(10)
            ->withQueryString();

        $unreadCount = $admin->unreadNotifications()->count();
        $totalNotifications = $admin->notifications()->count();

        $pageNotifications = $notifications->getCollection();

        $highCount = $pageNotifications->filter(
            fn ($notification) =>
                ($notification->data['risk_level'] ?? '') === 'high'
        )->count();

        $mediumCount = $pageNotifications->filter(
            fn ($notification) =>
                ($notification->data['risk_level'] ?? '') === 'medium'
        )->count();

        $lowCount = $pageNotifications->filter(
            fn ($notification) =>
                ($notification->data['risk_level'] ?? '') === 'low'
        )->count();

        return view('admin.notifications.index', array_merge(
            compact(
                'notifications',
                'unreadCount',
                'totalNotifications',
                'highCount',
                'mediumCount',
                'lowCount'
            ),
            $filters
        ));
    }

    /**
     * Export filtered notifications as CSV.
     */
    public function export(Request $request)
    {
        $filters = $this->getFilters($request);

        $notifications = $this->buildQuery($filters)->get();

        $filename = 'scamalert-notifications-' . now()->format('Y-m-d_H-i-s') . '.csv';

        return response()->streamDownload(function () use ($notifications) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for correct display in Excel.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Titre',
                'Message',
                'Niveau de risque',
                'Statut',
                'Date',
                'Heure',
                'ID Signalement',
            ], ';');

            foreach ($notifications as $notification) {
                $data = $notification->data ?? [];

                fputcsv($handle, [
                    $data['title'] ?? 'Notification',
                    $data['message'] ?? '',
                    strtoupper($data['risk_level'] ?? 'unknown'),
                    is_null($notification->read_at) ? 'Non lue' : 'Lue',
                    $notification->created_at?->format('d/m/Y') ?? '',
                    $notification->created_at?->format('H:i:s') ?? '',
                    $data['report_id'] ?? '',
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    /**
     * Mark one notification as read.
     */
    public function markAsRead(string $id): RedirectResponse
    {
        $notification = auth()->user()
            ->notifications()
            ->whereKey($id)
            ->firstOrFail();

        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;

        if (is_string($url)) {
            $path = parse_url($url, PHP_URL_PATH);

            if (
                is_string($path) &&
                str_starts_with($path, '/admin/') &&
                !str_starts_with($path, '//')
            ) {
                return redirect()->to(url($path));
            }
        }

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'Notification marquée comme lue.');
    }

    /**
     * Mark all unread notifications as read.
     */
    public function markAllAsRead(): RedirectResponse
    {
        auth()->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}
