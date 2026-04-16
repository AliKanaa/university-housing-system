<?php

namespace App\Http\Controllers;

use App\Models\bookingrequst;
use App\Models\academicYears;
use App\Models\buildings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * عرض صفحة إنشاء طلب حجز
     */
    public function create()
    {
        //يحصل على المستخدم الحالي المسجل دخوله
        $user = Auth::user();

        // فحص إذا كان هناك طلب نشط
        $existingRequest = bookingrequst::where('user_id', $user->id)
            ->whereIn('statusbooking', ['pending', 'accept'])
            ->first();

        if ($existingRequest) {
            return redirect()
                ->route('dashboard')
                ->with('info', 'لديك طلب حجز نشط بالفعل');
        }

        // جلب السنوات الأكاديمية المتاحة
        $academicYears = academicYears::orderBy('startdate', 'desc')->get();

        // جلب المباني المناسبة حسب نوع المستخدم والجنس
        $buildings = $this->getAvailableBuildings($user);

        return view('booking.create', compact('academicYears', 'buildings', 'user'));
    }

    /**
     * جلب المباني المتاحة حسب نوع المستخدم
     */
    private function getAvailableBuildings($user)
    {
        $userTypeName = $user->usertype->name;

        if ($userTypeName === 'student') {
            // الطلاب: مباني الطلاب فقط حسب الجنس
            return buildings::where('user_type_id', $user->usertype_id)
                ->where('gender', $user->gender)
                ->get();
        } else {
            // الموظفين والدكاترة: المباني المشتركة (STAFF) حسب الجنس
            $employeeTypeId = \App\Models\UserTypes::where('name', 'employee')->first()->id;

            return buildings::where('user_type_id', $employeeTypeId)
                ->where('gender', $user->gender)
                ->get();
        }
    }

    /**
     * حفظ طلب الحجز
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
           // 'academic_year_id' => ['required', 'exists:academic_years,id'],
            'building_id' => ['required', 'exists:buildings,id'],
        ], [
           // 'academic_year_id.required' => 'يرجى اختيار السنة الأكاديمية',
            'building_id.required' => 'يرجى اختيار المبنى',
        ]);

        $user = Auth::user();

        // جلب السنة الأكاديمية الحالية تلقائياً
         $currentYear = academicYears::orderBy('startdate', 'desc')->first();
         if (!$currentYear) {
          return back()->with('error', 'حدث خطأ في تحديد السنة الأكاديمية');
        }

        // التحقق من عدم وجود طلب نشط
        $existingRequest = bookingrequst::where('user_id', $user->id)
            ->whereIn('statusbooking', ['pending', 'accept'])
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'لديك طلب حجز نشط بالفعل');
        }

        // التحقق من توافق المبنى مع بيانات المستخدم
        $building = buildings::findOrFail($validated['building_id']);

        if ($building->gender != $user->gender) {
            return back()->with('error', 'المبنى المختار غير متوافق مع جنسك');
        }

        // التحقق الإضافي للموظفين والدكاترة
        $userTypeName = $user->usertype->name;
        if (in_array($userTypeName, ['employee', 'doctor'])) {
            $employeeTypeId = \App\Models\UserTypes::where('name', 'employee')->first()->id;

            if ($building->user_type_id != $employeeTypeId) {
                return back()->with('error', 'المبنى المختار غير مخصص للموظفين والدكاترة');
            }
        }

        // إنشاء طلب الحجز
        $bookingRequest = bookingrequst::create([
            'user_id' => $user->id,
            'academic_year_id' => $currentYear->id,
            // 'academic_year_id' => $validated['academic_year_id'],
            'building_id' => $validated['building_id'],
            'statusbooking' => 'pending',
            'note_admin' => null,
        ]);

        return redirect()
            ->route('documents.upload')
            ->with('success', 'تم إنشاء طلب الحجز بنجاح. يرجى رفع الوثائق المطلوبة');
    }

    /**
     * عرض تفاصيل طلب الحجز,
     */
    public function show($id)
    {
        $bookingRequest = bookingrequst::with(['building', 'academicYear', 'documentations'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('booking.show', compact('bookingRequest'));
    }

    /**
     * تحديد نوع الغرفة المطلوبة حسب نوع المستخدم والحالة الاجتماعية
     * هذه الدالة ستستخدم في لوحة تحكم الأدمن عند التوزيع
     */
    public function getRequiredRoomCapacity($user)
    {
        $userTypeName = $user->usertype->name;

        if ($userTypeName === 'student') {
            // الطلاب: 4 أسرّة في الغرفة
            return 4;
        }

        if (in_array($userTypeName, ['employee', 'doctor'])) {
            // المتزوج: غرفة خاصة (1 سرير)
            if ($user->maritd_status === 'married') {
                return 1;
            }
            // الأعزب: غرفة مشتركة (2 سرير)
            return 2;
        }

        return 2; // افتراضي
    }
}
