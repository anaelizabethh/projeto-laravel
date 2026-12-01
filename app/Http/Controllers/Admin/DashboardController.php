<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use App\Services\AdminDashboardData;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(AdminDashboardData $dashboardData): View
    {
        $settings = SchoolSetting::query()->findOrFail(1);

        return view('admin.dashboard', [
            ...$dashboardData->forYear($settings->academic_year),
        ]);
    }
}
