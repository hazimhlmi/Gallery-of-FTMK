<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Admin;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Pail\ValueObjects\Origin\Console;

use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function checkStaffNumber($id)
    {
        $staffMember = DB::table('staff_list')->where('staff_number', $id)->first();

        if ($staffMember) {
            // Check if already registered
            $existingUser = Staff::where('staff_id', $id)->exists();
            if ($existingUser) {
                return response()->json(['status' => 'registered', 'message' => 'This Staff ID is already registered.']);
            }
            return response()->json(['status' => 'found', 'data' => $staffMember]);
        }

        return response()->json(['status' => 'not_found', 'message' => 'Staff ID not found in records.']);
    }

    public function showSignup()
    {
        return view('register');
    }

    public function signup(Request $request)
    {
        if ($request->has('register_as_staff')) {
            $request->validate([
                'username' => 'required|unique:staff_users',
                'email' => [
                    'required',
                    'email',
                    'regex:/^[a-zA-Z0-9._%+-]+@utem\.edu\.my$/i',
                    'unique:staff_users'
                ],
                'password' => [
                    'required',
                    'min:6',
                    'regex:/^[a-zA-Z0-9@\/.]+$/'
                ],
                'staff_id' => 'required|exists:staff_list,staff_number|unique:staff_users,staff_id',
            ], [
                'email.regex' => 'Email must be a valid @utem.edu.my address.',
                'password.min' => 'Password must be at least 6 characters.',
                'password.regex' => 'Password can only contain letters, numbers, and the characters @ / .',
            ]);

            Staff::create([
                'staff_id' => $request->input('staff_id'),
                'username' => $request->input('username'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
            ]);
        } else {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users',
                'password' => [
                    'required',
                    'min:6',
                    'regex:/^[a-zA-Z0-9@\/.]+$/'
                ],
            ], [
                'password.regex' => 'Password can only contain letters, numbers, and the characters @ / .',
            ]);

            User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
            ]);
        }

        return redirect()->route('login')->with('success', 'Account created. Please login.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff_users,staff_id',
            'email' => 'required|email|exists:staff_users,email',
            'password' => [
                'required',
                'min:6',
                'confirmed',
                'regex:/^[a-zA-Z0-9@\/.]+$/'
            ],
        ], [
            'staff_id.exists' => 'Staff ID not found in our user records.',
            'email.exists' => 'Email not found in our user records.',
            'password.regex' => 'Password can only contain letters, numbers, and the characters @ / .',
        ]);

        $staff = Staff::where('staff_id', $request->staff_id)
            ->where('email', $request->email)
            ->first();

        if (!$staff) {
            return back()->with('error', 'The Staff ID and Email do not match our records.');
        }

        $staff->password = Hash::make($request->password);
        $staff->save();

        return redirect()->route('login')->with('success', 'Password has been reset successfully. Please login.');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // Login Logic customized for Staff priority (Staff ID or Email)
        $identity = $request->input('identity');
        $password = $request->input('password');

        // Check if input is empty (handled by frontend, but good for backend too)
        if (empty($identity) || empty($password)) {
            return back()->with('error', 'Please enter Staff ID/Email and Password.');
        }

        // Try to find staff by either email or staff_id
        $staff = Staff::where('email', $identity)
            ->orWhere('staff_id', $identity)
            ->first();

        // Admin fallback (keep for safety if needed, check by email)
        $admin = Admin::where('email', $identity)->first();

        if (!$staff && !$admin) {
            return back()->with('error', 'Account not found.');
        }

        if ($staff) {
            // Verify password
            // Attempt to check hash first. If it fails (exception due to invalid hash format) or returns false, check plain text.
            $passwordMatched = false;
            try {
                if (Hash::check($password, $staff->password)) {
                    $passwordMatched = true;
                }
            } catch (\Exception $e) {
                // Not a valid hash or other error, proceed to check plain text
            }

            if (!$passwordMatched) {
                // Fallback: Check plain text (for seeded users)
                if ($password === $staff->password) {
                    $passwordMatched = true;
                    // Security Upgrade: Hash it now for next time
                    $staff->password = Hash::make($password);
                    $staff->save();
                }
            }

            if (!$passwordMatched) {
                return back()->with('error', 'Wrong password');
            }

            // Check if account is archived
            if ($staff->status === 'archived') {
                return back()->with('error', 'This account has been archived and cannot log in.');
            }

            Auth::guard('staff')->login($staff);
            return redirect()->route('staff_view.homestaff')->with('success', 'Login successful');
        }

        if ($admin) {
            // Verify password with fallback for plain text
            $passwordMatched = false;
            try {
                if (Hash::check($password, $admin->password)) {
                    $passwordMatched = true;
                }
            } catch (\Exception $e) {
                // Not a valid hash
            }

            if (!$passwordMatched && $password === $admin->password) {
                $passwordMatched = true;
                $admin->password = Hash::make($password);
                $admin->save();
            }

            if (!$passwordMatched) {
                return back()->with('error', 'Wrong password');
            }
            Auth::guard('admin')->login($admin);
            return redirect()->route('admin_view.dashboard')->with('success', 'Login successful');
        }

        // User login intentionally omitted/disabled as per request "hanya untuk staff sahaja"
        return back()->with('error', 'Login restricted to Staff only.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
