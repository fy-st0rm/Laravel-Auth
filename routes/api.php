<?php

use App\Models\User;
use App\Models\Role;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

// Login
Route::post('/login', function (Request $request) {
	$request->validate([
		'email' => 'required|email',
		'password' => 'required',
	]);

	$user = User::where('email', $request->email)->first();

	if (! $user || ! Hash::check($request->password, $user->password)) {
		throw ValidationException::withMessages([
			'email' => ['The provided credentials are incorrect.'],
		]);
	}

	return ['token' => $user->createToken('api-token')->plainTextToken];
});

// Register
Route::post('/register', function (Request $request) {
	$validator = Validator::make($request->all(), [
		'name' => 'required|string|max:255',
		'email' => 'required|string|email|max:255|unique:users',
		'password' => 'required|string'
	]);

	if ($validator->fails()) {
		return response()->json([
			'message' => 'Validation failed',
			'errors' => $validator->errors()
		], 422);
	}

	$user = User::create([
		'name' => $request->name,
		'email' => $request->email,
		'password' => Hash::make($request->password),
	]);

	$token = $user->createToken('api-token')->plainTextToken;

	return response()->json([
		'user' => $user,
		'token' => $token
	], 201);
});

// Logout
Route::middleware('auth:sanctum')->post('/logout', function (Request $request) {
	$request->user()->currentAccessToken()->delete();
	return response()->json(['message' => 'Logged out']);
});

// Add Role
Route::middleware('auth:sanctum')->post('/add_role', function (Request $request) {
	$request->validate([
		'role' => 'required|string|exists:roles,name',
	]);

    $user = $request->user();
	$role = Role::where('name', $request->role)->first();
    
    if (!$role) {
	    return response()->json([
	    	'message' => "Invalid role '{$request->role}'",
	    ], 400);
    }

	$user->roles()->syncWithoutDetaching([$role->id]); // add without removing existing

	return response()->json([
		'message' => "Role '{$role->name}' assigned to user '{$user->name}'."
	]);
});

// Protected Route Example
Route::middleware('auth:sanctum')->get('/', function (Request $request) {
    return response()->json(['message' => 'Welcome home!']);
});

Route::middleware('auth:sanctum', 'role:user')->get('/user', function (Request $request) {
    return response()->json(['message' => 'Welcome user!']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->get('/admin', function (Request $request) {
    return response()->json(['message' => 'Welcome admin!']);
});

Route::middleware(['auth:sanctum', 'role:moderator'])->get('/mod', function (Request $request) {
    return response()->json(['message' => 'Welcome moderator!']);
});

Route::middleware(['auth:sanctum', 'role:user,admin,moderator'])->get('/dashboard', function (Request $request) {
    return response()->json(['message' => 'Welcome to dashboard!']);
});