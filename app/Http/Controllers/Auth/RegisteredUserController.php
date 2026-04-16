<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmailVerification;
use App\Mail\OtpMail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // القيم الافتراضية المؤقتة - سيتم تحديثها في صفحة استكمال البيانات
            'nationalityID' => null,
            'maritd_status' => null,
            'phone' => null,
            'gender' => null,
            'faculty' => null,
            'usertype_id' => null,
        ]);
        event(new Registered($user));
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        // حفظ OTP في قاعدة البيانات (صلاحية 10 دقائق)
        EmailVerification::create([
            'user_id' => $user->id,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
            'is_verified' => false
        ]);

        // إرسال OTP عبر البريد
        try {
            Mail::to($user->email)->send(new OtpMail($otp, $user->name));
        } catch (\Exception $e) {
            // في حالة فشل الإرسال
            return back()->withErrors(['email' => 'فشل إرسال رمز التحقق. حاول مرة أخرى.']);
        }

        Auth::login($user);

        // توجيه المستخدم لصفحة استكمال البيانات
       // return redirect()->route('profile.complete');

           // توجيه لصفحة إدخال OTP
        return redirect()->route('otp.verify')
            ->with('success', 'تم إرسال رمز التحقق إلى بريدك الإلكتروني');
    }
}
