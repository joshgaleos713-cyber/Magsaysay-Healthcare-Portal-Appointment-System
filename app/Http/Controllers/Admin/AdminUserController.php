<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            if ($request->role === 'admin') {
                $query->where('is_admin', true);
            } elseif ($request->role === 'user') {
                $query->where('is_admin', false);
            }
        }

        if (Schema::hasColumn('users', 'is_active') && $request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $users = $query->with('assignedAdmin')->paginate(12)->withQueryString();
        $staffMembers = User::where('is_admin', true)->orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.users.index', compact('users', 'staffMembers'));
    }

    public function updateAssignment(Request $request, User $user)
    {
        abort_if($user->is_admin, 403, 'Only patient accounts can be assigned.');

        $data = $request->validate([
            'assigned_admin_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $staff = null;
        if (! empty($data['assigned_admin_id'])) {
            $staff = User::where('is_admin', true)->findOrFail($data['assigned_admin_id']);
        }

        $user->assigned_admin_id = $staff?->id;
        $user->save();

        return back()->with('status', 'Patient assignment updated successfully.');
    }

    public function toggleActive(User $user)
    {
        if (! Schema::hasColumn('users', 'is_active')) {
            $message = 'The is_active column is not available yet.';
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }
            return back()->with('status', $message);
        }

        if (auth()->id() === $user->id) {
            $message = 'You cannot disable your own account.';
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }
            return back()->with('status', $message);
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        $message = 'User account status updated successfully.';
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_active' => $user->is_active
            ]);
        }

        return back()->with('status', $message);
    }

    public function makeAdmin(User $user)
    {
        $user->is_admin = true;
        $user->save();

        $message = 'User promoted to admin successfully.';
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_admin' => true
            ]);
        }

        return back()->with('status', $message);
    }

    public function removeAdmin(User $user)
    {
        if (auth()->id() === $user->id) {
            $message = 'You cannot remove your own admin access.';
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }
            return back()->with('status', $message);
        }

        $user->is_admin = false;
        $user->save();

        $message = 'Admin access removed successfully.';
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_admin' => false
            ]);
        }

        return back()->with('status', $message);
    }

    public function destroy(User $user)
    {
        if (auth('admin')->id() === $user->id || auth()->id() === $user->id) {
            $message = 'You cannot delete your own account.';
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }

            return back()->with('status', $message);
        }

        if ($user->is_admin && User::where('is_admin', true)->count() <= 1) {
            $message = 'You cannot delete the last admin account.';
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }

            return back()->with('status', $message);
        }

        $user->delete();

        $message = 'User account deleted successfully.';
        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('status', $message);
    }

    /**
     * Show current admin user's profile.
     */
    public function profile()
    {
        $admin = auth('admin')->user();
        return view('admin.profile', compact('admin'));
    }
}
