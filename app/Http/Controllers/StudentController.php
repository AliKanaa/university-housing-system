<?php

namespace App\Http\Controllers;

use App\Models\Students;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * عرض صفحة استكمال بيانات الطالب
     */
    public function showCompleteStudentInfo()
    {
        $user = Auth::user();

        // التأكد من أن المستخدم من نوع طالب
        if ($user->usertype->name !== 'student') {
            return redirect()->route('documents.upload');
        }

        // إذا كانت بيانات الطالب موجودة، انتقل للوثائق
        if ($user->student) {
            return redirect()->route('booking.create');
        }

        return view('student.complete');
    }

    /**
     * حفظ بيانات الطالب
     */
    public function completeStudentInfo(Request $request)
    {
        $validated = $request->validate([
            'studentLevel' => ['required', Rule::in(['1', '2', '3', '4', '5'])],
            'unversitynumber' => ['required', 'string', 'max:50', 'unique:students,unversitynumber'],
            'academicstatus' => ['required', Rule::in(['failed', 'freshman', 'passed'])],
        ], [
            'studentLevel.required' => 'المستوى الدراسي مطلوب',
            'unversitynumber.required' => 'الرقم الجامعي مطلوب',
            'unversitynumber.unique' => 'الرقم الجامعي مسجل مسبقاً',
            'academicstatus.required' => 'الحالة الأكاديمية مطلوبة',
        ]);

        // إنشاء سجل الطالب
        Students::create([
            'user_id' => Auth::id(),
            'studentLevel' => $validated['studentLevel'],
            'unversitynumber' => $validated['unversitynumber'],
            'academicstatus' => $validated['academicstatus'],
        ]);

        // الانتقال لصفحة إنشاء طلب الحجز
        return redirect()
            ->route('booking.create')
            ->with('success', 'تم حفظ بيانات الطالب بنجاح');
    }
}
