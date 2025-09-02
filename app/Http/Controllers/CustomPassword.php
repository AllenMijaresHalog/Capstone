<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

use App\Mail\AppMailer; // Import your Mailable
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str; // For generating secure random strings
use App\Models\VerificationCode;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class CustomPassword extends Controller
{
    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */

    public function sendVerification(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);
        
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => __('Invalid Email Address.')]);
        }
        
        $verificationCode = Str::upper(Str::random(5));
    
        // Store the verification code in the database
        VerificationCode::updateOrCreate(
            ['email' => $request->email],
            ['code' => $verificationCode, 'expires_at' => now()->addMinutes(10)] // Set expiration time
        );
        
        $data = [
            'verificationCode' => $verificationCode,
            'verificationMessage' => __('This is your verification code to reset your password.')
        ];
        
        try {
            Mail::to($request->email)->send(new AppMailer('Password Reset Verification', $data));
            return response()->json(['success' => true, 'message' => __('Mail sent successfully!')]);
        } catch (\Exception $e) {
            \Log::error('Mail sending failed: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['success' => false, 'message' => __('Failed to send mail.')], 500);
        }
    }
    
    public function validateCode(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'verificationCode' => ['required', 'string'],
        ]);
    
        $verification = VerificationCode::where('email', $request->email)
            ->where('code', $request->verificationCode)
            ->where('expires_at', '>', now()) // Check if the code is not expired
            ->first();
    
        if ($verification) {
            // Code is valid
            $verification->delete();
            return response()->json(['success' => true, 'message' => __('Verification code is valid.')]);
        } else {
            // Code is invalid or expired
            return response()->json(['success' => false, 'message' => __('Invalid or expired verification code.')]);
        }
    }
    
    public function changePassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'newPassword' => ['required', 'string', 'min:8'], // Ensure to confirm the password
        ]);
        
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            \Log::error($user);
            return response()->json(['success' => false, 'message' => __('User not found.')]);
        }
        $user->password = Hash::make($request->newPassword); // Hash the new password
        $user->save();
    
        return response()->json(['success' => true, 'message' => __('Password changed successfully.')]);
    }
}
