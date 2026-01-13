<?php

namespace App\Http\Controllers\Beneficiary;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $beneficiary = Auth::user()->beneficiary;
        return view('beneficiary.profile', compact('beneficiary'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'address' => 'required',
            'birthdate' => 'required|date',
            'valid_id' => 'required|file|mimes:jpg,png,pdf'
        ]);

        $path = $request->file('valid_id')->store('valid_ids', 'public');

        Auth::user()->beneficiary->update([
            'address' => $request->address,
            'birthdate' => $request->birthdate,
            'valid_id' => $path,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }
}

