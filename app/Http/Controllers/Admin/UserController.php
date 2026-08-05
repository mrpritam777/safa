<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user')->withCount('taskSubmissions');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('mobile', 'like', '%' . $request->search . '%')
                    ->orWhere('referral_code', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->loadCount(['taskSubmissions', 'referredUsers']);
        $transactions = Transaction::where('user_id', $user->id)->latest()->take(15)->get();
        return view('admin.users.show', compact('user', 'transactions'));
    }

    public function toggleStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => ['required', 'in:active,suspended,banned'],
        ]);

        $user->update(['status' => $request->status]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Account ' . ucfirst($request->status),
            'message' => "Your account status has been changed to {$request->status}. If you believe this is a mistake, please contact support.",
            'type' => 'system',
        ]);

        return back()->with('success', "User account is now {$request->status}.");
    }

    public function adjustBalance(Request $request, User $user)
    {
        $request->validate([
            'type' => ['required', 'in:credit,debit'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $amount = (float) $request->amount;
        $locked = User::where('id', $user->id)->lockForUpdate()->first();

        if ($request->type === 'credit') {
            $locked->balance += $amount;
        } else {
            if ($locked->availableBalance() < $amount) {
                return back()->with('error', 'Insufficient user balance.');
            }
            $locked->balance = max(0, $locked->balance - $amount);
        }
        $locked->save();

        Transaction::create([
            'user_id' => $locked->id,
            'type' => 'admin_adjustment',
            'balance_type' => 'balance',
            'direction' => $request->type === 'credit' ? 'credit' : 'debit',
            'amount' => $amount,
            'balance_after' => (float) $locked->balance,
            'description' => $request->description ?: 'Manual balance adjustment by admin',
            'status' => 'completed',
        ]);

        Notification::create([
            'user_id' => $locked->id,
            'title' => 'Balance ' . ($request->type === 'credit' ? 'Credited' : 'Debited'),
            'message' => 'Your balance has been ' . ($request->type === 'credit' ? 'credited' : 'debited') . ' by ' . number_format($amount, 2) . ' by the administrator.',
            'type' => 'system',
        ]);

        return back()->with('success', 'Balance adjusted successfully.');
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users'],
            'mobile' => ['nullable', 'string', 'max:20', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'balance' => ['nullable', 'numeric', 'min:0'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'balance' => $request->balance ?? 0,
            'referral_code' => strtoupper(substr(uniqid('SAFA'), 0, 7)),
        ]);

        return back()->with('success', 'User account created successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        $user->delete();
        return back()->with('success', 'User account deleted.');
    }
}
