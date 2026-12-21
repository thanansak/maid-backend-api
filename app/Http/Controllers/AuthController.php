<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Login user and create session.
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // Detect if login is email or username
        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [
            $field => $request->login,
            'password' => $request->password,
        ];

        // Clear any stale session data left in the cookie driver.
        // After migrate:fresh the browser may still carry an old session
        // with a UUID that no longer exists, which confuses Auth::attempt().
        // Use flush() instead of invalidate() to avoid double session-ID
        // regeneration (invalidate + regenerate after login) that can
        // break the cookie session driver.
        $request->session()->flush();

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.',
            ], 401);
        }

        $request->session()->regenerate();

        $user = $request->user();

        // Return full user data (same format as /api/user) so the
        // frontend can use it directly without a second request.
        $permissions = $user->hasRole('developer')
            ? \Spatie\Permission\Models\Permission::pluck('name')
            : $user->getAllPermissions()->pluck('name');

        return response()->json([
            'user' => [
                ...$user->toArray(),
                'permissions' => $permissions,
                'roles' => $user->getRoleNames(),
                'role' => $user->getRoleNames()->first(),
                'avatar_url' => $user->getFirstMediaUrl('profile', 'preview') ?: null,
            ],
        ]);
    }

    /**
     * Logout user and invalidate session.
     */
    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    /**
     * Get authenticated user.
     */
    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        // Developer bypass — return ทุก permission เพื่อให้ frontend menu แสดงครบ
        $permissions = $user->hasRole('developer')
            ? \Spatie\Permission\Models\Permission::pluck('name')
            : $user->getAllPermissions()->pluck('name');

        return response()->json([
            ...$user->toArray(),
            'permissions' => $permissions,
            'roles' => $user->getRoleNames(),
            'role' => $user->getRoleNames()->first(),
            'avatar_url' => $user->getFirstMediaUrl('profile', 'preview') ?: null,
        ]);
    }

    // ── Password Reset (OTP) ──

    /**
     * Send OTP to user's email.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = $request->email;

        // Check if user exists
        $user = User::where('email', $email)->first();
        if (!$user) {
            return response()->json([
                'message' => 'ไม่พบอีเมลนี้ในระบบ',
            ], 404);
        }

        // Cooldown: 60 seconds between requests
        $lastOtp = PasswordResetOtp::where('email', $email)
            ->latest('created_at')
            ->first();

        $elapsed = $lastOtp ? (int) $lastOtp->created_at->diffInSeconds(now(), true) : 60;
        if ($lastOtp && $elapsed < 60) {
            $remaining = 60 - $elapsed;
            return response()->json([
                'message' => "กรุณารอ {$remaining} วินาทีก่อนส่ง OTP อีกครั้ง",
                'cooldown' => $remaining,
            ], 429);
        }

        // Generate 6-character alphanumeric OTP (uppercase + digits, no ambiguous chars)
        $chars = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $otp = '';
        for ($i = 0; $i < 6; $i++) {
            $otp .= $chars[random_int(0, strlen($chars) - 1)];
        }

        // Store hashed OTP (expires in 10 minutes)
        PasswordResetOtp::create([
            'email'      => $email,
            'otp'        => Hash::make($otp),
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);

        // Send email
        Mail::to($email)->send(new OtpMail($otp));

        return response()->json([
            'message' => 'ส่ง OTP ไปที่อีเมลเรียบร้อยแล้ว',
        ]);
    }

    /**
     * Verify OTP and return reset token.
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp'   => ['required', 'string', 'size:6'],
        ]);

        // Find the latest non-verified OTP for this email
        $record = PasswordResetOtp::where('email', $request->email)
            ->whereNull('verified_at')
            ->latest('created_at')
            ->first();

        if (!$record || $record->isExpired()) {
            return response()->json([
                'message' => 'OTP ไม่ถูกต้องหรือหมดอายุแล้ว',
            ], 422);
        }

        if (!Hash::check($request->otp, $record->otp)) {
            return response()->json([
                'message' => 'OTP ไม่ถูกต้อง',
            ], 422);
        }

        // Mark as verified and generate reset token
        $resetToken = Str::uuid()->toString();
        $record->update([
            'verified_at' => now(),
            'reset_token' => $resetToken,
        ]);

        return response()->json([
            'message'     => 'ยืนยัน OTP สำเร็จ',
            'reset_token' => $resetToken,
        ]);
    }

    /**
     * Reset password using reset token.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email'                 => ['required', 'email'],
            'reset_token'           => ['required', 'string'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Find verified record with matching token
        $record = PasswordResetOtp::where('email', $request->email)
            ->where('reset_token', $request->reset_token)
            ->whereNotNull('verified_at')
            ->first();

        if (!$record || $record->isExpired()) {
            return response()->json([
                'message' => 'ลิงก์รีเซ็ตรหัสผ่านไม่ถูกต้องหรือหมดอายุ',
            ], 422);
        }

        // Update password
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'message' => 'ไม่พบผู้ใช้งาน',
            ], 404);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Cleanup: delete all OTPs for this email
        PasswordResetOtp::where('email', $request->email)->delete();

        return response()->json([
            'message' => 'เปลี่ยนรหัสผ่านสำเร็จ',
        ]);
    }
}
