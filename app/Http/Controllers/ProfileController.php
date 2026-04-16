<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserTypes;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * عرض صفحة استكمال البيانات الشخصية
     */
    public function showCompleteProfile()
    {
        $user = Auth::user();

        // ⚠️ جديد: فحص التحقق من البريد
    $latestVerification = $user->emailVerifications()
        ->where('is_verified', true)  // ✅ تأكد من أنه موثق
        ->latest()
        ->first();

    if (!$latestVerification) {
        return redirect()->route('otp.verify')
            ->with('warning', 'يرجى التحقق من بريدك الإلكتروني أولاً');
    }

        // إذا كانت البيانات مكتملة، انتقل للخطوة التالية
        if ($this->isProfileComplete($user)) {
            return $this->redirectToNextStep($user);
        }

        // جلب أنواع المستخدمين
        $userTypes = UserTypes::all();

        return view('profile.complete', compact('userTypes'));
    }

    /**
     * حفظ البيانات الشخصية
     */
    public function completeProfile(Request $request)
    {
        $validated = $request->validate([
            'nationalityID' => ['required', 'string', 'max:20', 'unique:users,nationalityID,' . Auth::id()],
            'phone' => ['required', 'string', 'max:20'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'maritd_status' => ['required', Rule::in(['single', 'married'])],
            'faculty' => ['required', Rule::in([
                'informatics engineering',
                'technical engineering',
                'architecture',
                'electrical and electronic',
                'mechanical engineering',
                'agricultural engineering',
                'medicine',
                'pharmacy',
                'dentistry',
                'nursing',
                'chemistry',
                'mathematics',
                'physics',
                'economics',

                // الكليات الجديدة
            'arts', 'tourism', 'sharia', 'fine_arts', 'psychology',
            'arabic_literature', 'english_literature', 'french_literature',
            'other_languages', 'history', 'geography', 'philosophy',
            'sociology', 'archaeology'
            ])],
            'usertype_id' => ['required', 'exists:user_types,id'],
        ], [
            'nationalityID.required' => 'الرقم الوطني مطلوب',
            'nationalityID.unique' => 'الرقم الوطني مسجل مسبقاً',
            'phone.required' => 'رقم الهاتف مطلوب',
            'gender.required' => 'الجنس مطلوب',
            'maritd_status.required' => 'الحالة الاجتماعية مطلوبة',
            'faculty.required' => 'الكلية مطلوبة',
            'usertype_id.required' => 'نوع المستخدم مطلوب',
        ]);

        // تحديث بيانات المستخدم
        $user = Auth::user();
        $user->update($validated);

        // الانتقال للخطوة التالية حسب نوع المستخدم
        return $this->redirectToNextStep($user->fresh());
    }

    /**
     * فحص اكتمال البيانات
     */
    private function isProfileComplete($user)
    {
        return !empty($user->nationalityID)
            && !empty($user->phone)
            && !empty($user->gender)
            && !empty($user->maritd_status)
            && !empty($user->faculty)
            && !empty($user->usertype_id);
    }

    /**
     * التوجيه للخطوة التالية حسب نوع المستخدم
     */
    private function redirectToNextStep($user)
    {
        // تحديث العلاقة
        $user->load('usertype');

        $userType = $user->usertype->name;

        // إذا كان طالباً، انتقل لصفحة بيانات الطالب
        if ($userType === 'student') {
            // فحص إذا كانت بيانات الطالب موجودة
            if (!$user->student) {
                return redirect()->route('student.complete');
            }
        }

        // الانتقال لصفحة إنشاء طلب الحجز
        return redirect()->route('booking.create');
    }

    /**
     * عرض لوحة التحكم الشخصية
     */
    public function dashboard()
    {
        $user = Auth::user();

        // جلب آخر طلب حجز للمستخدم
        $bookingRequest = $user->bookingRequests()
            ->with(['building', 'academicYear'])
            ->latest()
            ->first();

        // إذا تم قبول الطلب، جلب بيانات السرير والغرفة
        $assignedBed = null;
        if ($bookingRequest && $bookingRequest->statusbooking === 'accept') {
            $assignedBed = $user->beds()
                ->with(['room.building'])
                ->first();
        }

        return view('dashboard', compact('user', 'bookingRequest', 'assignedBed'));
    }
}
