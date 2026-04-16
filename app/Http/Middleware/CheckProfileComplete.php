<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckProfileComplete
{
    /**
     * التحقق من اكتمال البيانات الشخصية
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // السماح بالوصول لصفحات التسجيل وتسجيل الدخول
        if (!$user) {
            return $next($request);
        }


        // **جديد: فحص التحقق من البريد الإلكتروني**
        $latestVerification = $user->emailVerifications()->latest()->first();
        if (!$latestVerification || !$latestVerification->is_verified) {
            return redirect()
                ->route('otp.verify')
                ->with('warning', 'يرجى التحقق من بريدك الإلكتروني أولاً');
        }


        // فحص اكتمال البيانات الأساسية
        if (empty($user->nationalityID) ||
            empty($user->phone) ||
            empty($user->gender) ||
            empty($user->maritd_status) ||
            empty($user->faculty) ||
            empty($user->usertype_id)) {

            return redirect()
                ->route('profile.complete')
                ->with('warning', 'يرجى استكمال البيانات الشخصية أولاً');
        }

        // إذا كان طالباً، التحقق من بيانات الطالب
        if ($user->usertype && $user->usertype->name === 'student' && !$user->student) {
            return redirect()
                ->route('student.complete')
                ->with('warning', 'يرجى استكمال بيانات الطالب أولاً');
        }

        return $next($request);
    }
}
