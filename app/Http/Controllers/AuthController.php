<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Display the login page.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard(Auth::user()->role);
        }

        return view('auth.login');
    }

    /**
     * Display the student registration page.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard(Auth::user()->role);
        }

        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('auth.register', compact('departments'));
    }

    /**
     * Register a new student account.
     *
     * Public registration can ONLY create student accounts.
     * All new accounts require Admin approval.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:150',
                'regex:/^[\pL\pM\s.\'-]+$/u',
            ],

            'student_number' => [
                'required',
                'string',
                'max:50',
                'unique:students,student_number',
            ],

            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255',
                'unique:users,email',
                'unique:students,email',
            ],

            'department_id' => [
                'required',
                'integer',
                Rule::exists('departments', 'id')
                    ->where('is_active', true),
            ],

            'course' => [
                'required',
                'string',
                'max:150',
            ],

            'year_level' => [
                'required',
                'string',
                'max:30',
            ],

            'section' => [
                'nullable',
                'string',
                'max:50',
            ],

            'contact_number' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'full_name.regex' =>
                'The full name must not contain numbers or special characters.',

            'student_number.unique' =>
                'This student number is already registered.',

            'email.unique' =>
                'This email address is already registered.',

            'department_id.exists' =>
                'Please select a valid active department.',

            'password.confirmed' =>
                'The password confirmation does not match.',
        ]);

        DB::transaction(function () use ($validated) {

            // Create the user account.
            // The role is always student, never supplied by the form.
            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'student',
                'account_status' => 'pending',
            ]);

            // Create the student's profile.
            Student::create([
                'user_id' => $user->id,
                'student_number' => $validated['student_number'],
                'full_name' => $validated['full_name'],
                'department_id' => $validated['department_id'],
                'course' => $validated['course'],
                'year_level' => $validated['year_level'],
                'section' => $validated['section'] ?? null,
                'email' => $validated['email'],
                'contact_number' => $validated['contact_number'] ?? null,
                'is_active' => false,
            ]);
        });

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Registration successful! Your account is awaiting Admin approval.'
            );
    }

    /**
     * Authenticate a user.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email:rfc',
            ],

            'password' => [
                'required',
                'string',
            ],
        ]);

        $throttleKey = Str::lower($request->input('email'))
            . '|' . $request->ip();

        // Limit login attempts.
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. Please try again later.',
            ]);
        }

        // Check email and password.
        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => 'The email or password you entered is incorrect.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        // Prevent inactive or pending accounts from logging in.
        if (Auth::user()->account_status !== 'active') {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Your account is inactive or awaiting Admin approval',
            ]);
        }

        // Regenerate session after successful authentication.
        $request->session()->regenerate();

        return $this->redirectToDashboard(Auth::user()->role);
    }

    /**
     * Redirect users according to their assigned role.
     */
    private function redirectToDashboard(string $role)
    {
        $routes = [
            'admin' => 'admin.dashboard',
            'ssg_officer' => 'officer.dashboard',
            'adviser' => 'adviser.dashboard',
            'student' => 'student.dashboard',
        ];

        if (!isset($routes[$role])) {
            Auth::logout();

            abort(403, 'Your account has an invalid role.');
        }

        return redirect()->route($routes[$role]);
    }

    /**
     * Log out the authenticated user.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
