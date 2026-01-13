<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\ApplicationStatusLog;
use Illuminate\Support\Facades\Auth;
use App\Services\SmsService;

class ApplicationController extends Controller
{
    // Show all applications
    public function index()
    {
        $applications = Application::with(['beneficiary.user', 'assistanceType'])
            ->latest()
            ->get();

        return view('staff.application.index', compact('applications'));
    }

    // Show single application
    public function show($id)
    {
        $application = Application::with(['beneficiary.user', 'assistanceType'])
            ->findOrFail($id);

        return view('staff.application.show', compact('application'));
    }

    // Approve or Deny application
    public function update(Request $request, $id)
    {
        // 1️⃣ Validate
        $request->validate([
            'status' => 'required|in:approved,denied',
            'remarks' => 'nullable|string'
        ]);

        // 2️⃣ Fetch application
        $application = Application::with(['beneficiary.user', 'assistanceType'])
            ->findOrFail($id);

        $oldStatus = $application->status;

        // 3️⃣ Update application
        $application->update([
            'status' => $request->status,
            'remarks' => $request->remarks
        ]);

        // 4️⃣ Log status change
        if ($oldStatus !== $application->status) {
            ApplicationStatusLog::create([
                'application_id' => $application->id,
                'status' => $application->status,
                'changed_by' => Auth::id(),
            ]);
        }

        // 5️⃣ Send SMS
        if ($application->beneficiary?->user?->phone) {
            $sms = new SmsService();

            $message = "Hello {$application->beneficiary->user->name}, your AICS application for {$application->assistanceType->name} has been {$application->status}.";

            $sms->send($application->beneficiary->user->phone, $message);
        }

        // 6️⃣ Redirect
        return redirect()
            ->route('staff.applications')
            ->with('success', 'Application updated successfully.');
    }
}
