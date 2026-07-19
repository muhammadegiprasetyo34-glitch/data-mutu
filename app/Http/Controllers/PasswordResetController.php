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
    /**
     * Step 1: Kirim kode OTP ke email
     */
    public function sendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'Email ini tidak terdaftar di sistem kami.'
        ]);

        $email = $request->email;
        $user = User::where('email', $email)->first();

        // Generate 6 digit OTP
        $otp = sprintf("%06d", mt_rand(1, 999999));

        // Delete old tokens
        DB::table('password_resets')->where('email', $email)->delete();

        // Insert new token
        DB::table('password_resets')->insert([
            'email' => $email,
            'token' => Hash::make($otp),
            'created_at' => Carbon::now()
        ]);

        // Kirim email
        try {
            Mail::send('emails.reset_password', ['otp' => $otp, 'user' => $user], function($message) use($email) {
                $message->from('noreply@sidamu.test', 'Sistem SIDAMU');
                $message->to($email);
                $message->subject('Kode Verifikasi Reset Password - SIDAMU');
            });
        } catch (\Exception $e) {
            // Jika gagal kirim email (misal SMTP belum disetup), kita tetap pura-pura berhasil untuk dev/testing.
            // Atau untuk simulasi offline kita return error
            // Tapi karena user mungkin mengetes ini offline, kita bisa tangkap errornya
            // Di environment asli, throw error atau log
            \Log::error('Mail Error: ' . $e->getMessage());
            return response()->json([
                'success' => false, 
                'message' => 'Gagal mengirim email. Pastikan setting SMTP (di .env) sudah benar. Cek log untuk detailnya.'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kode verifikasi telah dikirim ke email Anda.'
        ]);
    }

    /**
     * Step 2: Verifikasi kode OTP
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code'  => 'required|digits:6'
        ]);

        $reset = DB::table('password_resets')->where('email', $request->email)->first();

        if (!$reset) {
            return response()->json(['success' => false, 'message' => 'Sesi reset password tidak ditemukan.'], 400);
        }

        // Cek kedaluwarsa (misal 15 menit)
        if (Carbon::parse($reset->created_at)->addMinutes(15)->isPast()) {
            DB::table('password_resets')->where('email', $request->email)->delete();
            return response()->json(['success' => false, 'message' => 'Kode verifikasi telah kedaluwarsa.'], 400);
        }

        if (!Hash::check($request->code, $reset->token)) {
            return response()->json(['success' => false, 'message' => 'Kode verifikasi tidak valid.'], 400);
        }

        return response()->json(['success' => true, 'message' => 'Kode valid. Silakan masukkan password baru.']);
    }

    /**
     * Step 3: Simpan password baru
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'code'     => 'required|digits:6',
            'password' => 'required|min:8|confirmed'
        ]);

        $reset = DB::table('password_resets')->where('email', $request->email)->first();

        if (!$reset || !Hash::check($request->code, $reset->token)) {
            return response()->json(['success' => false, 'message' => 'Verifikasi gagal. Ulangi proses dari awal.'], 400);
        }

        // Update password
        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        // Hapus token
        DB::table('password_resets')->where('email', $request->email)->delete();

        return response()->json([
            'success' => true, 
            'message' => 'Password berhasil direset! Silakan login.'
        ]);
    }
}
