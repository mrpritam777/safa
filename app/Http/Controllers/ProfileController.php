<?php

namespace App\Http\Controllers;

use App\Models\Kyc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $kyc = Kyc::where('user_id', $user->id)->latest()->first();
        return view('profile.index', compact('user', 'kyc'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'mobile' => ['nullable', 'string', 'regex:/^[0-9+\- ]{8,15}$/', 'unique:users,mobile,' . $user->id],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $avatarPath = $user->avatar;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'avatar' => $avatarPath,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password changed successfully.');
    }

    public function kyc()
    {
        $user = Auth::user();
        $kyc = Kyc::where('user_id', $user->id)->latest()->first();
        return view('profile.kyc', compact('user', 'kyc'));
    }

    public function submitKyc(Request $request)
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'document_type' => ['required', 'in:aadhaar,pan,passport,driving_license'],
            'document_number' => ['required', 'string', 'max:64'],
            'front_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'back_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'selfie' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $user = Auth::user();

        Kyc::create([
            'user_id' => $user->id,
            'full_name' => $request->full_name,
            'document_type' => $request->document_type,
            'document_number' => $request->document_number,
            'front_image' => $request->file('front_image')->store('kyc', 'public'),
            'back_image' => $request->file('back_image')?->store('kyc', 'public'),
            'selfie' => $request->file('selfie')->store('kyc', 'public'),
            'status' => 'pending',
        ]);

        $user->kyc_status = 'pending';
        $user->save();

        return redirect()->route('user.profile')->with('success', 'KYC submitted for review. Our team will verify your documents shortly.');
    }
}
