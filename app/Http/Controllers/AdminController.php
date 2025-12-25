<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller; // يُفضل استخدام هذا بدلاً من Controller

class AdminController extends Controller
{

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'pending_users' => User::where('status', 'pending')->count(),
            'approved_users' => User::where('status', 'approved')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function pendingUsersPage()
    {
        $users = User::where('status', 'pending')->paginate(20);
        return view('admin.pending_users', compact('users'));
    }

    public function approveUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->status !== 'pending') {
            return back()->withErrors(['error' => 'User is not pending']);
        }

        $user->update(['status' => 'approved']);
        return back()->with('success', 'تمت الموافقة على المستخدم بنجاح');
    }

    public function rejectUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->status !== 'pending') {
            return back()->withErrors(['error' => 'User is not pending']);
        }

        $user->update(['status' => 'rejected']);
        return back()->with('success', 'تم رفض المستخدم بنجاح');
    }
}
