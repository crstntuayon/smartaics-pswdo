<?php

namespace App\Http\Controllers\Beneficiary;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;
use App\Models\AssistanceType;

class ApplicationController extends Controller
{
    public function create()
    {
        $assistanceTypes = AssistanceType::all();
        return view('beneficiary.application.create', compact('assistanceTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'assistance_type_id' => 'required|exists:assistance_types,id',
            'amount_requested' => 'required|numeric|min:1',
        ]);

        $application = Application::create([
            'beneficiary_id' => Auth::user()->beneficiary->id,
            'assistance_type_id' => $request->assistance_type_id,
            'amount_requested' => $request->amount_requested,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('beneficiary.applications')
            ->with('success', 'Application submitted successfully.');
    }

    public function index()
    {
        $applications = Auth::user()
            ->beneficiary
            ->applications()
            ->latest()
            ->get();

        return view('beneficiary.application.index', compact('applications'));
    }
}
