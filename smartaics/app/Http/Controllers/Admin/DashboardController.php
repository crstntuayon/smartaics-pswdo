<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\AssistanceType;

class DashboardController extends Controller
{
   public function index()
{
    // Total applications
    $totalApplications = Application::count();

    // Applications by status
    $statusCounts = Application::select('status')
        ->selectRaw('count(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');

    return view('admin.dashboard', compact('totalApplications', 'statusCounts'));
}
}

