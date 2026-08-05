<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;

class SecurityLogController extends Controller
{
    public function index()
    {
        $logs = LoginLog::with('user')->latest()->paginate(25);
        return view('admin.security-logs.index', compact('logs'));
    }
}
