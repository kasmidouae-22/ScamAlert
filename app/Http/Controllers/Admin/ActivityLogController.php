<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        // البحث
        $search = $request->query('search', '');

        $search = is_string($search)
            ? trim(substr($search, 0, 100))
            : '';

        // الفلترة حسب نوع النشاط
        $action = $request->query('action', 'all');

        $action = is_string($action)
            ? substr(trim($action), 0, 100)
            : 'all';

        // الفلترة حسب التاريخ
        $from = $request->query('from', '');
        $to = $request->query('to', '');

        $from = is_string($from) ? $from : '';
        $to = is_string($to) ? $to : '';

        // التحقق من صحة التواريخ
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) ||
            !strtotime($from) ||
            date('Y-m-d', strtotime($from)) !== $from) {
            $from = '';
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $to) ||
            !strtotime($to) ||
            date('Y-m-d', strtotime($to)) !== $to) {
            $to = '';
        }

        if ($from !== '' && $to !== '' && $from > $to) {
            [$from, $to] = [$to, $from];
        }

        // الترتيب
        $sort = $request->query('sort', 'newest');

        if (!in_array($sort, ['newest', 'oldest'], true)) {
            $sort = 'newest';
        }

        // بناء الاستعلام
        $query = ActivityLog::with('admin');

        // البحث في الوصف واسم المسؤول ونوع النشاط
        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhereHas('admin', function (Builder $adminQuery) use ($search) {
                        $adminQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // فلترة نوع النشاط
        if ($action !== '' && $action !== 'all') {
            $query->where('action', $action);
        }

        // فلترة التاريخ
        if ($from !== '') {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to !== '') {
            $query->whereDate('created_at', '<=', $to);
        }

        // الترتيب حسب التاريخ
        if ($sort === 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        // جلب أنواع النشاطات الموجودة
        $actions = ActivityLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        // العدد الإجمالي
        $totalActivities = ActivityLog::count();

        // جلب النتائج
        $activities = $query
            ->paginate(10)
            ->withQueryString();

        return view('admin.activity-logs.index', compact(
            'activities',
            'actions',
            'totalActivities',
            'search',
            'action',
            'from',
            'to',
            'sort'
        ));
    }
}
