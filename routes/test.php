<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/test-admin', function () {
    $user = User::where('email', 'admin@example.com')->first();
    
    if (!$user) {
        return "Admin user NOT found in database";
    }
    
    return response()->json([
        'exists' => true,
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'role' => $user->role,
        'is_admin' => $user->isAdmin(),
        'password_hash' => $user->password,
    ]);
});

Route::get('/test-login', function () {
    return view('admin.auth.login');
});