<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'pendingReports' => Report::pending()->count(),
            'totalReports' => Report::query()->count(),
            'suspendedUsers' => User::query()->whereNotNull('suspended_at')->count(),
            'unverifiedUsers' => User::query()->whereNull('email_verified_at')->count(),
            'recentReports' => Report::query()
                ->with(['reporter', 'reportable'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
