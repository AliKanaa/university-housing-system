<?php

namespace App\Http\Controllers;

use App\Models\EmailVerification;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    /**
     * عرض صفحة إدخال OTP
     */
    public function showVerifyForm()
    {
        $user = Auth::user();

        // التحقق إذا كان المستخدم مسجل دخول
        if (!$user) {
            return redirect()->route('login');
        }

        // التحقق إذا كان البريد موثقاً مسبقاً
        $latestVerification = $user->emailVerifications()->latest()->first();
        if ($latestVerification && $latestVerification->is_verified) {
            return redirect()->route('profile.complete');
        }

        return view('auth.verify-otp', compact('user'));
    }

    /**
     * التحقق من OTP
     */
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6']
        ], [
            'otp.required' => 'يرجى إدخال رمز التحقق',
            'otp.size' => 'رمز التحقق يجب أن يكون 6 أرقام'
        ]);

        $user = Auth::user();

        // جلب آخر OTP للمستخدم
        $verification = $user->emailVerifications()
            ->where('is_verified', false)
            ->latest()
            ->first();

        // فحص وجود OTP
        if (!$verification) {
            return back()->withErrors(['otp' => 'لم يتم العثور على رمز تحقق. اطلب رمزاً جديداً.']);
        }

        // فحص انتهاء الصلاحية
        if ($verification->isExpired()) {
            return back()->withErrors(['otp' => 'انتهت صلاحية رمز التحقق. اطلب رمزاً جديداً.']);
        }

        // فحص تطابق OTP
        if ($verification->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'رمز التحقق غير صحيح']);
        }

        // تحديث حالة التحقق
        $verification->update(['is_verified' => true]);

        // الانتقال لصفحة استكمال البيانات
        return redirect()->route('profile.complete')
            ->with('success', 'تم التحقق من البريد الإلكتروني بنجاح');
    }

    /**
     * إعادة إرسال OTP
     */
    public function resend()
    {
        $user = Auth::user();

        // توليد OTP جديد
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // حذف OTP القديمة غير المفعلة
        $user->emailVerifications()->where('is_verified', false)->delete();

        // حفظ OTP الجديدة
        EmailVerification::create([
            'user_id' => $user->id,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
            'is_verified' => false
        ]);

        // إرسال البريد
        try {
            Mail::to($user->email)->send(new OtpMail($otp, $user->name));
            return back()->with('success', 'تم إرسال رمز تحقق جديد');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'فشل إرسال رمز التحقق']);
        }
    }
}
