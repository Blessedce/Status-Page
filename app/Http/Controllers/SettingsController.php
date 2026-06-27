<?php

namespace App\Http\Controllers;

use App\Models\NotificationEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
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
        // Only require the user to be logged in.
        // Removed the admin authorization check.
        $this->middleware('auth');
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
            $rawPassword = $request->password;

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($rawPassword),
                'is_admin' => $request->has('is_admin'),
            ]);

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
     */
    public function editUser(User $user)
    {
        $users = User::all();
        return view('settings', compact('user', 'users'));
    }

    /**
     * Update a user.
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
     */
    public function destroyUser(User $user)
    {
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
