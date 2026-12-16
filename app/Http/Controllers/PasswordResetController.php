<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    // Show Forgot Password Form
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // Generate and Send OTP
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'This email is not registered.'
            ]);
        }

        // Generate 6 digit OTP
        $otp = (string) random_int(100000, 999999);

        // Save hashed OTP in database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now()
            ]
        );

        // Send OTP to email
        try {
            Mail::raw(
                "Your ResolveIQ password reset OTP is: $otp\n\nThis OTP is valid for 5 minutes. Do not share it with anyone.",
                function ($message) use ($request) {
                    $message->to($request->email)
                        ->subject('ResolveIQ - Password Reset OTP');
                }
            );
        } catch (\Exception $e) {
            DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->delete();

            return back()->withErrors([
                'email' => 'Unable to send OTP. Please check your mail settings.'
            ]);
        }

        session([
            'password_reset_email' => $request->email
        ]);

        return redirect()->route('otp.form')
            ->with('success', 'OTP sent successfully to your email.');
    }

    // Show OTP Form
    public function showOtpForm()
    {
        if (!session()->has('password_reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-otp');
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $email = session('password_reset_email');

        if (!$email) {
            return redirect()->route('password.request');
        }

        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$record) {
            return back()->withErrors([
                'otp' => 'OTP not found. Please request a new OTP.'
            ]);
        }

        // Check OTP expiry (5 minutes)
        if (Carbon::parse($record->created_at)->addMinutes(5)->isPast()) {
            DB::table('password_reset_tokens')
                ->where('email', $email)
                ->delete();

            return redirect()->route('password.request')
                ->withErrors([
                    'email' => 'OTP expired. Please request a new OTP.'
                ]);
        }

        // Verify OTP
        if (!Hash::check($request->otp, $record->token)) {
            return back()->withErrors([
                'otp' => 'Invalid OTP. Please try again.'
            ]);
        }

        // Mark OTP as verified
        session([
            'otp_verified' => true
        ]);

        DB::table('password_reset_tokens')
            ->where('email', $email)
            ->delete();

        return redirect()->route('password.change.form')
            ->with('success', 'OTP verified successfully. Set your new password.');
    }

    // Show Change Password Form
    public function showChangePasswordForm()
    {
        if (!session('otp_verified') || !session('password_reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.change-password');
    }

    // Update New Password
    public function updatePassword(Request $request)
    {
        if (!session('otp_verified') || !session('password_reset_email')) {
            return redirect()->route('password.request');
        }

        $request->validate([
            'password' => 'required|min:8|confirmed'
        ]);

        $user = User::where(
            'email',
            session('password_reset_email')
        )->first();

        if (!$user) {
            session()->forget([
                'password_reset_email',
                'otp_verified'
            ]);

            return redirect()->route('password.request');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Clear reset session
        session()->forget([
            'password_reset_email',
            'otp_verified'
        ]);

        return redirect()->route('login')
            ->with('success', 'Password changed successfully. Please login.');
    }
}
