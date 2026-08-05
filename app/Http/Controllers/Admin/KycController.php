<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kyc;
use App\Models\Notification;
use Illuminate\Http\Request;

class KycController extends Controller
{
    public function index(Request $request)
    {
        $query = Kyc::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kycs = $query->latest()->paginate(15)->withQueryString();
        return view('admin.kyc.index', compact('kycs'));
    }

    public function approve(Kyc $kyc)
    {
        $kyc->update(['status' => 'approved', 'reviewed_at' => now()]);
        $kyc->user->update(['kyc_status' => 'approved']);

        Notification::create([
            'user_id' => $kyc->user_id,
            'title' => 'KYC Approved',
            'message' => 'Your KYC verification has been approved. You can now withdraw funds.',
            'type' => 'system',
            'link' => route('user.kyc'),
        ]);

        return back()->with('success', 'KYC approved.');
    }

    public function reject(Request $request, Kyc $kyc)
    {
        $request->validate(['note' => ['required', 'string', 'max:1000']]);

        $kyc->update(['status' => 'rejected', 'admin_note' => $request->note, 'reviewed_at' => now()]);
        $kyc->user->update(['kyc_status' => 'rejected']);

        Notification::create([
            'user_id' => $kyc->user_id,
            'title' => 'KYC Rejected',
            'message' => 'Your KYC verification was rejected. Reason: ' . $request->note,
            'type' => 'system',
            'link' => route('user.kyc'),
        ]);

        return back()->with('success', 'KYC rejected.');
    }
}
