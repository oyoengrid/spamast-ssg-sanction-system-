<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Display and filter users.
     */
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->when($request->filled('account_status'), function ($query) use ($request) {
                $query->where('account_status', $request->account_status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalUsers = User::count();

        $totalAdmins = User::where('role', 'admin')->count();

        $totalOfficers = User::where('role', 'ssg_officer')->count();

        $totalAdvisers = User::where('role', 'adviser')->count();

        $totalStudents = User::where('role', 'student')->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'totalAdmins',
            'totalOfficers',
            'totalAdvisers',
            'totalStudents'
        ));
    }

    /**
     * Show the create user form.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a new user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => [
                'required',
                Rule::in(['admin', 'ssg_officer', 'adviser', 'student']),
            ],
            'account_status' => [
                'required',
                Rule::in(['active', 'inactive', 'pending']),
            ],
        ]);

        User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'account_status' => $validated['account_status'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account created successfully.');
    }

    /**
     * Show the edit user form.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update an existing user.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'role' => [
                'required',
                Rule::in(['admin', 'ssg_officer', 'adviser', 'student']),
            ],
            'account_status' => [
                'required',
                Rule::in(['active', 'inactive', 'pending']),
            ],
        ]);

        if ($user->id === $request->user()->id) {
            if ($validated['role'] !== 'admin') {
                return back()
                    ->withInput()
                    ->withErrors(['role' => 'You cannot change your own Admin role.']);
            }

            if ($validated['account_status'] !== 'active') {
                return back()
                    ->withInput()
                    ->withErrors(['account_status' => 'You cannot deactivate your own account.']);
            }
        }

        $user->name = trim($validated['name']);
        $user->email = strtolower(trim($validated['email']));
        $user->role = $validated['role'];
        $user->account_status = $validated['account_status'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account updated successfully.');
    }

    /**
     * Activate or deactivate an account.
     */
    public function toggleStatus(User $user)
    {
        if ($user->id === request()->user()->id) {
            return back()->with('error', 'You cannot change your own account status.');
        }

        $user->account_status =
            $user->account_status === 'active' ? 'inactive' : 'active';

        $user->save();

        return back()->with(
            'success',
            'User account status updated successfully.'
        );
    }

    /**
     * Delete a user account.
     */
    public function destroy(User $user)
    {
        if ($user->id === request()->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->role === 'admin') {
            return back()->with('error', 'Admin accounts cannot be deleted here.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account deleted successfully.');
    }
}
