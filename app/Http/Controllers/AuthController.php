<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api')->except([
            'sendOtp',
            'register',
            'login'
        ]);
    }

    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Generate OTP
        $otp = rand(1000, 9999);

        // Store OTP in cache for 5 minutes
        Cache::put('otp_' . $request->phone, $otp, now()->addMinutes(5));

        // In production, send OTP via SMS
        // For development, return it in response
        return response()->json([
            'message' => 'OTP sent successfully',
            'otp' => $otp, // Remove this in production
        ]);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|max:20|unique:users',
            'user_type' => 'required|in:tenant,owner',
            'otp' => 'required|string',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'profile_image' => 'required|image|max:2048',
            'id_image' => 'required|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verify OTP
        $cachedOtp = Cache::get('otp_' . $request->phone);
        if ($cachedOtp != $request->otp) {
            return response()->json(['error' => 'Invalid OTP'], 400);
        }

        // Upload images
        $profileImagePath = $request->file('profile_image')->store('profiles', 'public');
        $idImagePath = $request->file('id_image')->store('ids', 'public');

        // Create user
        $user = User::create([
            'phone' => $request->phone,
            'user_type' => $request->user_type,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'birth_date' => $request->birth_date,
            'profile_image' => $profileImagePath,
            'id_image' => $idImagePath,
            'status' => 'pending',
        ]);

        // Clear OTP
        Cache::forget('otp_' . $request->phone);

        return response()->json([
            'message' => 'Registration successful. Waiting for admin approval.',
            'user' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
            'otp' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verify OTP
        $cachedOtp = Cache::get('otp_' . $request->phone);
        if ($cachedOtp != $request->otp) {
            return response()->json(['error' => 'Invalid OTP'], 400);
        }

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        if ($user->status !== 'approved') {
            return response()->json(['error' => 'Account not approved yet'], 403);
        }

        // Update FCM token if provided
        if ($request->has('fcm_token')) {
            $user->update(['fcm_token' => $request->fcm_token]);
        }

        $token = JWTAuth::fromUser($user);

        Cache::forget('otp_' . $request->phone);

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
        ]);
    }

public function logout(Request $request)
{
    try {
        $token = JWTAuth::getToken();

        if (!$token) {
            return response()->json(['error' => 'Token not provided'], 400);
        }

        JWTAuth::invalidate($token);

        return response()->json(['message' => 'Logout successful']);
    } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
        return response()->json(['error' => 'Token is invalid'], 401);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Logout failed'], 500);
    }
}

    public function profile()
    {
        return response()->json(['user' => auth('api')->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth('api')->user();

        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|string|max:100',
            'last_name' => 'sometimes|string|max:100',
            'birth_date' => 'sometimes|date',
            'profile_image' => 'sometimes|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only(['first_name', 'last_name', 'birth_date']);

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $user->update($data);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user,
        ]);
    }
}
