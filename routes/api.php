<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// ---------------- Default Sanctum-protected route ----------------
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// ---------------- Test API Routes for Spatie Roles ----------------

// 1️⃣ Login endpoint
Route::post('/login', function(Request $request){
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message'=>'Invalid credentials'], 401);
    }

    return response()->json([
        'user' => $user,
        'roles' => $user->roles,
    ]);
});

// 2️⃣ Get all users with roles
Route::get('/users', function() {
    return User::with('roles')->get();
});

// 3️⃣ Optional: Create a test user
Route::post('/users', function(Request $request){
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        'role' => 'required|string|in:admin,user'
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    $user->assignRole($request->role);

    return response()->json([
        'message' => 'User created successfully',
        'user' => $user,
        'roles' => $user->roles
    ]);
});