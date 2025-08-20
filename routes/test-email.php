<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetByAdmin;
use App\Models\User;

Route::get('/test-email', function () {
    try {
        $user = User::first();
        $newPassword = 'TestPassword123';
        
        Mail::to($user->email)->send(new PasswordResetByAdmin($user, $newPassword));
        
        return 'Email sent successfully!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});
