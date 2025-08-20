<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use App\Models\User as UserModel;
use App\Models\Notification as NotificationModel;
use Illuminate\Http\Request;


class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Override sendResetLinkEmail to add admin notification
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
 
        $credentials = $request->only('email');

        // Find user by email
        $user = UserModel::where('email', $request->email)->first();

        // Find a default seller if needed
        $defaultSeller = UserModel::where('role', 'seller')->first();

        // Do not send reset link email to user, only notify admin
        $admins = UserModel::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            NotificationModel::create([
                'admin_id' => $admin->id,
                'seller_id' => ($user && $user->role === 'seller') ? $user->id : ($defaultSeller ? $defaultSeller->id : 1),
                'message' => 'User with email ' . $request->email . ' has requested a password reset.',
                'is_read' => false,
            ]);
        }
 
        // Return success message without sending email
        return back()->with('status', 'Password reset request has been sent to admin for approval.');
    }
}
