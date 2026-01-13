<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\AssistanceType;

class DashboardController extends Controller
{
    public function index()
    {
        // Pending applications only for staff
        $pendingApplications = Application::where('status','pending')->count();

        // Count by assistance type
        $typeCounts = AssistanceType::withCount('applications')->get();

        return view('staff.dashboard', compact('pendingApplications','typeCounts'));
    }
}
