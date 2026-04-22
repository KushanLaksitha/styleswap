<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', '!=', 'admin');
        if ($request->status) $query->where('status', $request->status);
        if ($request->role)   $query->where('role', $request->role);
        if ($request->search) {
            $query->where(fn($q) =>
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%")
            );
        }
        $users = $query->withCount(['products', 'orders'])->latest()->paginate(15)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['products', 'orders']);
        return view('admin.users.show', compact('user'));
    }

    public function toggleStatus(User $user)
    {
        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);
        return back()->with('success', "User {$newStatus}.");
    }

    public function verifySeller(User $user)
    {
        $user->update(['role' => 'seller', 'seller_verified' => true]);
        return back()->with('success', 'Seller verified!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}
