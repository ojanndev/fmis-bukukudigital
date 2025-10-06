<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BusinessProfileController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $existingProfile = $user->businessProfile;
        
        if ($existingProfile) {
            // If profile already exists, redirect to edit instead
            return redirect()->route('business-profile.edit', $existingProfile->id);
        }
        
        return view('business-profile.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'business_type' => 'nullable|string|max:100',
            'business_description' => 'nullable|string',
            'business_address' => 'nullable|string',
            'personal_finance_account' => 'nullable|string|max:255',
            'business_finance_account' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        
        // Check if user already has a business profile
        $existingProfile = $user->businessProfile;
        if ($existingProfile) {
            return redirect()->route('business-profile.edit', $existingProfile->id)
                ->with('error', 'Anda sudah memiliki profil bisnis.');
        }

        $businessProfile = new BusinessProfile();
        $businessProfile->user_id = $user->id;
        $businessProfile->business_name = $request->business_name;
        $businessProfile->business_type = $request->business_type;
        $businessProfile->business_description = $request->business_description;
        $businessProfile->business_address = $request->business_address;
        $businessProfile->personal_finance_account = $request->personal_finance_account;
        $businessProfile->business_finance_account = $request->business_finance_account;
        $businessProfile->is_separated = !empty($request->personal_finance_account) && !empty($request->business_finance_account);
        $businessProfile->setup_completed_at = now();
        $businessProfile->save();

        return redirect()->route('dashboard')
            ->with('success', 'Profil bisnis berhasil dibuat!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = Auth::user();
        $businessProfile = BusinessProfile::findOrFail($id);
        
        // Ensure the user owns this profile
        if ($businessProfile->user_id !== $user->id) {
            abort(403);
        }
        
        return view('business-profile.edit', compact('businessProfile'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'business_type' => 'nullable|string|max:100',
            'business_description' => 'nullable|string',
            'business_address' => 'nullable|string',
            'personal_finance_account' => 'nullable|string|max:255',
            'business_finance_account' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $businessProfile = BusinessProfile::findOrFail($id);
        
        // Ensure the user owns this profile
        if ($businessProfile->user_id !== $user->id) {
            abort(403);
        }

        $businessProfile->business_name = $request->business_name;
        $businessProfile->business_type = $request->business_type;
        $businessProfile->business_description = $request->business_description;
        $businessProfile->business_address = $request->business_address;
        $businessProfile->personal_finance_account = $request->personal_finance_account;
        $businessProfile->business_finance_account = $request->business_finance_account;
        $businessProfile->is_separated = !empty($request->personal_finance_account) && !empty($request->business_finance_account);
        $businessProfile->setup_completed_at = now();
        $businessProfile->save();

        return redirect()->route('dashboard')
            ->with('success', 'Profil bisnis berhasil diperbarui!');
    }
}
