<?php

namespace App\Http\Controllers;

use App\Models\NotificationEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\NewUserCredentialsMail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->is_admin) {
                return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
            }
            return $next($request);
        });
    }

    /**
     * Show the settings page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $users = User::all();
        return view('settings', compact('users'));
    }

    /**
     * Update user settings.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'email_notifications' => 'required|in:enabled,important,disabled',
            'theme' => 'required|in:light,dark,auto',
            'language' => 'required|in:en,es,fr,de,it',
        ]);

        return redirect()->route('settings')->with('success', 'Settings updated!');
    }

    /**
     * Store a new notification email.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:notification_emails,email',
        ]);

        if ($validator->fails()) {
            return redirect()->route('settings')
                ->withErrors($validator)
                ->withInput();
        }

        try {
            NotificationEmail::create([
                'email' => $request->email,
                'is_active' => true,
            ]);

            return redirect()->route('settings')
                ->with('success', 'Notification email added successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to add notification email', [
                'error' => $e->getMessage(),
                'email' => $request->email,
            ]);

            return redirect()->route('settings')
                ->with('error', 'Failed to add notification email: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove a notification email.
     *
     * @param \App\Models\NotificationEmail $email
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyEmail(NotificationEmail $email)
    {
        try {
            $email->delete();

            return redirect()->route('settings')
                ->with('success', 'Notification email removed successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to remove notification email', [
                'error' => $e->getMessage(),
                'email' => $email->email,
            ]);

            return redirect()->route('settings')
                ->with('error', 'Failed to remove notification email: ' . $e->getMessage());
        }
    }

    /**
     * Store a new user.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'is_admin' => 'nullable|in:on',
        ]);

        if ($validator->fails()) {
            return redirect()->route('settings')
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // This is to store the raw password before hashing for email sending
            $rawPassword = $request->password;

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($rawPassword),
                'is_admin' => $request->has('is_admin'),
            ]);

            // Send email with login credentials
            Mail::to($user->email)->send(new NewUserCredentialsMail($user, $rawPassword));

            return redirect()->route('settings')
                ->with('success', 'User created successfully and login credentials sent to ' . $user->email . '.');
        } catch (\Exception $e) {
            \Log::error('Failed to create user or send email', [
                'error' => $e->getMessage(),
                'email' => $request->email,
            ]);

            return redirect()->route('settings')
                ->with('error', 'Failed to create user or send login credentials email: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Edit a user.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\View\View
     */
    public function editUser(User $user)
    {
        $users = User::all();
        return view('settings', compact('user', 'users'));
    }

    /**
     * Update a user.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateUser(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'is_admin' => 'nullable|in:on',
        ]);

        if ($validator->fails()) {
            return redirect()->route('settings.users.edit', $user->id)
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $user->name = $request->name;
            $user->email = $request->email;
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->is_admin = $request->has('is_admin');
            $user->save();

            return redirect()->route('settings')
                ->with('success', 'User updated successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to update user', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
            ]);

            return redirect()->route('settings.users.edit', $user->id)
                ->with('error', 'Failed to update user: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Delete a user.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyUser(User $user)
    {
        // This is to prevent an admin from deleting themselves
        if ($user->id === Auth::id()) {
            return redirect()->route('settings')
                ->with('error', 'You cannot delete your own account.');
        }

        try {
            $user->delete();

            return redirect()->route('settings')
                ->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to delete user', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
            ]);

            return redirect()->route('settings')
                ->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }
}
