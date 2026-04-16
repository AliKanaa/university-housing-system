<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\bookingrequst;
use App\Models\rooms;
use App\Models\beds;
use App\Models\User;
use App\Models\buildings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * لوحة تحكم الأدمن الرئيسية
     */
    public function dashboard()
    {
        $stats = [
            'total_requests' => bookingrequst::count(),
            'pending_requests' => bookingrequst::where('statusbooking', 'pending')->count(),
            'accepted_requests' => bookingrequst::where('statusbooking', 'accept')->count(),
            'rejected_requests' => bookingrequst::where('statusbooking', 'unacceptable')->count(),

            'total_students' => User::whereHas('usertype', fn($q) => $q->where('name', 'student'))->count(),
            'total_employees' => User::whereHas('usertype', fn($q) => $q->where('name', 'employee'))->count(),
            'total_doctors' => User::whereHas('usertype',   fn($q) => $q->where('name', 'doctor'))->count(),

            'total_beds' => beds::count(),
            'available_beds' => beds::where('status', 'available')->count(),
            'occupied_beds' => beds::where('status', 'unavailable')->count(),
            'total_buildings' => buildings::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }


 /**
     * تصنيف الكليات حسب الأولوية
     */
    private function getPrioritiesFaculties()
    {
        return [
            'priority_1' => [ // أولوية 1 - تطبيقية
                'medicine' => 'الطب البشري',
                'pharmacy' => 'الصيدلة',
                'dentistry' => 'طب الأسنان',
                'nursing' => 'التمريض',
                'informatics engineering' => 'هندسة المعلوماتية',
                'technical engineering' => 'الهندسة التقنية',
                'architecture' => 'الهندسة المعمارية',
                'electrical and electronic' => 'الهندسة الكهربائية والإلكترونية',
                'mechanical engineering' => 'الهندسة الميكانيكية',
                'agricultural engineering' => 'الهندسة الزراعية',
            ],
            'priority_2' => [ // أولوية 2 - علوم أساسية
                'chemistry' => 'الكيمياء',
                'mathematics' => 'الرياضيات',
                'physics' => 'الفيزياء',
                'economics' => 'الاقتصاد',
            ],
            'priority_3' => [ // أولوية 3 - أدبية
                'arts' => 'الآداب والعلوم الإنسانية',
                'tourism' => 'كلية السياحة',
                'sharia' => 'كلية الشريعة',
                'fine_arts' => 'كلية الفنون الجميلة',
                'psychology' => 'الإرشاد النفسي',
                'arabic_literature' => 'اللغة العربية وآدابها',
                'english_literature' => 'اللغة الإنجليزية وآدابها',
                'french_literature' => 'اللغة الفرنسية وآدابها',
                'other_languages' => 'اللغات الأجنبية',
                'history' => 'قسم التاريخ',
                'geography' => 'قسم الجغرافيا',
                'philosophy' => 'قسم الفلسفة',
                'sociology' => 'علم الاجتماع',
                'archaeology' => 'علم الآثار والمتاحف',
            ],
        ];
    }

    public function studentRequests(Request $request)
{
    // ✅ تعريف المتغير هون أول شي
    $selectedPriority = $request->filled('priority') ? $request->priority : null;
    $prioritiesFaculties = $this->getPrioritiesFaculties();

    $query = bookingrequst::with(['user.usertype', 'user.student', 'building', 'academicYear'])
        ->whereHas('user.usertype', fn($q) => $q->where('name', 'student'));

    // تصفية حسب الحالة
    if ($request->filled('status')) {
        $query->where('statusbooking', $request->status);
    } else {
        $query->where('statusbooking', 'pending');
    }

    // تصفية حسب الكلية
    if ($request->filled('faculty')) {
        $query->whereHas('user', fn($q) => $q->where('faculty', $request->faculty));
    }

    // تصفية حسب المستوى الدراسي
    if ($request->filled('level')) {
        $query->whereHas('user.student', fn($q) => $q->where('studentLevel', $request->level));
    }

    // تصفية حسب الحالة الأكاديمية
    if ($request->filled('academic_status')) {
        $query->whereHas('user.student', fn($q) => $q->where('academicstatus', $request->academic_status));
    }

    // تصفية حسب الجنس
    if ($request->filled('gender')) {
        $query->whereHas('user', fn($q) => $q->where('gender', $request->gender));
    }

    // تصفية حسب الأولوية
    if ($selectedPriority && $selectedPriority !== 'all') {
        $facultiesForPriority = array_keys($prioritiesFaculties[$selectedPriority]);
        $query->whereHas('user', fn($q) => $q->whereIn('faculty', $facultiesForPriority));
    }

    // ✅ الترتيب الذكي - الجوين
    $query->join('users', 'bookingrequsts.user_id', '=', 'users.id')
          ->join('students', 'users.id', '=', 'students.user_id')
          ->leftJoin('user_types', 'users.usertype_id', '=', 'user_types.id');

    // ترتيب حسب الأولوية (الكلية)
    if (!$selectedPriority || $selectedPriority === 'all') {
        $query->orderByRaw($this->buildFacultyOrderCase());
    } else {
        $facultiesOrder = array_keys($prioritiesFaculties[$selectedPriority]);
        $caseStatement = "CASE users.faculty ";
        foreach ($facultiesOrder as $index => $faculty) {
            $caseStatement .= "WHEN ? THEN {$index} ";
        }
        $caseStatement .= "ELSE 999 END";
        $query->orderByRaw($caseStatement, $facultiesOrder);
    }

    // ترتيب حسب السنة الدراسية
    $query->orderByRaw("CAST(students.studentLevel AS UNSIGNED) ASC");

        // 1️⃣ أولاً: الحالة الأكاديمية (مستجد > ناجح > راسب)
        $query->orderByRaw("
            CASE students.academicstatus
                WHEN 'new' THEN 1
                WHEN 'pass' THEN 2
                WHEN 'fail' THEN 3
                ELSE 4
            END ASC
        ");

        // 2️⃣ ثانياً: السنة الدراسية (سنة 1 أولاً)
        $query->orderByRaw("CAST(students.studentLevel AS UNSIGNED) ASC");

        // 3️⃣ ثالثاً: ترتيب الكلية حسب الأولوية
        if (!$selectedPriority || $selectedPriority === 'all') {
            $query->orderByRaw($this->buildFacultyOrderCase());
        } else {
            $facultiesOrder = array_keys($prioritiesFaculties[$selectedPriority]);
            $caseStatement = "CASE users.faculty ";
            foreach ($facultiesOrder as $index => $faculty) {
                $caseStatement .= "WHEN ? THEN {$index} ";
            }
            $caseStatement .= "ELSE 999 END";
            $query->orderByRaw($caseStatement, $facultiesOrder);
        }

        // 4️⃣ أخيراً: تاريخ الطلب
        $query->orderBy('bookingrequsts.created_at', 'asc')
            ->select('bookingrequsts.*');

    $requests = $query->paginate(20);

    $faculties = [
        'informatics engineering'    => 'هندسة المعلوماتية',
        'technical engineering'      => 'الهندسة التقنية',
        'architecture'               => 'الهندسة المعمارية',
        'electrical and electronic'  => 'الهندسة الكهربائية والإلكترونية',
        'mechanical engineering'     => 'الهندسة الميكانيكية',
        'agricultural engineering'   => 'الهندسة الزراعية',
        'medicine'                   => 'الطب البشري',
        'pharmacy'                   => 'الصيدلة',
        'dentistry'                  => 'طب الأسنان',
        'nursing'                    => 'التمريض',
        'chemistry'                  => 'الكيمياء',
        'mathematics'                => 'الرياضيات',
        'physics'                    => 'الفيزياء',
        'economics'                  => 'الاقتصاد',
        'arts'                       => 'الآداب والعلوم الإنسانية',
        'tourism'                    => 'كلية السياحة',
        'sharia'                     => 'كلية الشريعة',
        'fine_arts'                  => 'كلية الفنون الجميلة',
        'psychology'                 => 'الإرشاد النفسي',
        'arabic_literature'          => 'اللغة العربية وآدابها',
        'english_literature'         => 'اللغة الإنجليزية وآدابها',
        'french_literature'          => 'اللغة الفرنسية وآدابها',
        'other_languages'            => 'اللغات الأجنبية',
        'history'                    => 'قسم التاريخ',
        'geography'                  => 'قسم الجغرافيا',
        'philosophy'                 => 'قسم الفلسفة',
        'sociology'                  => 'علم الاجتماع',
        'archaeology'                => 'علم الآثار والمتاحف',
    ];

    return view('admin.requests.students', compact('requests', 'faculties', 'prioritiesFaculties'));
}

/**
 * بناء CASE statement لترتيب الكليات حسب الأولوية
 */
private function buildFacultyOrderCase(): string
{
    $allFaculties = [];
    $index = 0;

    foreach ($this->getPrioritiesFaculties() as $priority => $faculties) {
        foreach (array_keys($faculties) as $faculty) {
            $allFaculties[$faculty] = $index++;
        }
    }

    $case = "CASE users.faculty ";
    foreach ($allFaculties as $faculty => $order) {
        $escaped = addslashes($faculty);
        $case .= "WHEN '{$escaped}' THEN {$order} ";
    }
    $case .= "ELSE 999 END";

    return $case;
}




    /**
     * عرض طلبات الموظفين
     */
    public function employeeRequests(Request $request)
    {
        $query = bookingrequst::with(['user.usertype', 'building', 'academicYear'])
            ->whereHas('user.usertype', fn($q) => $q->where('name', 'employee'));

        if ($request->filled('status')) {
            $query->where('statusbooking', $request->status);
        } else {
            $query->where('statusbooking', 'pending');
        }

        if ($request->filled('gender')) {
            $query->whereHas('user', fn($q) => $q->where('gender', $request->gender));
        }

        if ($request->filled('marital_status')) {
            $query->whereHas('user', fn($q) => $q->where('maritd_status', $request->marital_status));
        }

        $requests = $query->orderBy('created_at', 'asc')->paginate(20);

        return view('admin.requests.employees', compact('requests'));
    }

    /**
     * عرض طلبات الدكاترة
     */
    public function doctorRequests(Request $request)
    {
        $query = bookingrequst::with(['user.usertype', 'building', 'academicYear'])
            ->whereHas('user.usertype', fn($q) => $q->where('name', 'doctor'));

        if ($request->filled('status')) {
            $query->where('statusbooking', $request->status);
        } else {
            $query->where('statusbooking', 'pending');
        }

        if ($request->filled('gender')) {
            $query->whereHas('user', fn($q) => $q->where('gender', $request->gender));
        }

        if ($request->filled('marital_status')) {
            $query->whereHas('user', fn($q) => $q->where('maritd_status', $request->marital_status));
        }

        $requests = $query->orderBy('created_at', 'asc')->paginate(20);

        return view('admin.requests.doctors', compact('requests'));
    }

    /**
     * عرض تفاصيل طلب معين
     */
    public function showRequest($id)
    {
        $request = bookingrequst::with([
            'user.usertype',
            'user.student',
            'building',
            'academicYear',
            'documentations'
        ])->findOrFail($id);

        return view('admin.requests.show', compact('request'));
    }

    /**
     * قبول طلب وتوزيع تلقائي
     */
    // public function acceptRequest(Request $request, $id)
    // {
    //     DB::beginTransaction();

    //     try {
    //         $bookingRequest = bookingrequst::with(['user.usertype', 'building'])->findOrFail($id);
    //         $user = $bookingRequest->user;

    //         // تحديد سعة الغرفة المطلوبة
    //         $requiredCapacity = $this->getRequiredRoomCapacity($user);

    //         // البحث عن غرفة مناسبة
    //         $room = $this->findAvailableRoom($bookingRequest->building_id, $requiredCapacity);

    //         if (!$room) {
    //             return back()->with('error', 'لا توجد غرف متاحة في المبنى المحدد');
    //         }

    //         // البحث عن سرير متاح
    //         $bed = beds::where('room_id', $room->id)
    //             ->where('status', 'available')
    //             ->whereNull('user_id')
    //             ->first();

    //         if (!$bed) {
    //             return back()->with('error', 'لا توجد أسرّة متاحة');
    //         }

    //         // تخصيص السرير
    //         $bed->update([
    //             'user_id' => $user->id,
    //             'status' => 'unavailable',
    //         ]);

    //         // تحديث الغرفة
    //         $room->decrement('availablebeds');
    //         $room->increment('current_occupancy');

    //         //تحديث بيانات الغرفة الى غير متاحة ,
    //         if ($room->availablebeds == 0) {
    //             $room->update(['status' => 'unavailable']);
    //         }

    //         // قبول الطلب ,وارسال الرد
    //         $bookingRequest->update([
    //             'statusbooking' => 'accept',
    //             'note_admin' => $request->note_admin ?? "تم قبول طلبك وتخصيص المبنى {$room->building->number} - الغرفة {$room->room_Number} - السرير {$bed->bed_number}",
    //         ]);

    //     //     DB::commit();

    //     //     return back()->with('success', "تم قبول الطلب بنجاح! المبنى: {$room->building->number} | الغرفة: {$room->room_Number} | السرير: {$bed->bed_number}");

    //     // } catch (\Exception $e) {
    //     //     DB::rollBack();
    //     //     return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
    //     // }

    //      // **جديد: إرسال إيميل القبول**
    //         try {
    //             \Mail::to($user->email)->send(new \App\Mail\BookingAcceptedMail($bookingRequest->fresh(), $bed));
    //         } catch (\Exception $mailException) {
    //             // في حالة فشل الإرسال، نسجل الخطأ لكن لا نوقف العملية
    //             \Log::error('فشل إرسال إيميل القبول: ' . $mailException->getMessage());

    //             DB::commit();

    //             return back()->with('warning', "تم قبول الطلب بنجاح! لكن فشل إرسال الإيميل. المبنى: {$room->building->number} | الغرفة: {$room->room_Number} | السرير: {$bed->bed_number}");
    //         }

    //         DB::commit();

    //         return back()->with('success', "تم قبول الطلب وإرسال إيميل للمستخدم بنجاح! المبنى: {$room->building->number} | الغرفة: {$room->room_Number} | السرير: {$bed->bed_number}");

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
    //     }
    // }



    public function acceptRequest(Request $request, $id)
{
    DB::beginTransaction();

    try {
        $bookingRequest = bookingrequst::with(['user.usertype', 'building'])->findOrFail($id);
        $user = $bookingRequest->user;

        // تحديد سعة الغرفة المطلوبة
        $requiredCapacity = $this->getRequiredRoomCapacity($user);

        // البحث عن غرفة مناسبة
        $room = $this->findAvailableRoom($bookingRequest->building_id, $requiredCapacity);

        if (!$room) {
            return back()->with('error', 'لا توجد غرف متاحة في المبنى المحدد');
        }

        // البحث عن سرير متاح
        $bed = beds::where('room_id', $room->id)
            ->where('status', 'available')
            ->whereNull('user_id')
            ->first();

        if (!$bed) {
            return back()->with('error', 'لا توجد أسرّة متاحة');
        }

        // تخصيص السرير
        $bed->update([
            'user_id' => $user->id,
            'status' => 'unavailable',
        ]);

        // تحديث الغرفة
        $room->decrement('availablebeds');
        $room->increment('current_occupancy');

        // تحديث بيانات الغرفة إلى غير متاحة
        if ($room->availablebeds == 0) {
            $room->update(['status' => 'unavailable']);
        }

        // قبول الطلب وإرسال الرد
        $bookingRequest->update([
            'statusbooking' => 'accept',
            'note_admin' => $request->note_admin ?? "تم قبول طلبك وتخصيص السكن الخاص بك. يرجى مراجعة التفاصيل في لوحة التحكم.",
        ]);

        // ✅ حفظ التغييرات في قاعدة البيانات أولاً
        DB::commit();

        // ✅ إرسال الإيميل بعد الـ commit (خارج الـ Transaction)
        try {
            // ✅ إنشاء Mail Object بسيط
            $mail = new \App\Mail\BookingAcceptedMail(
                $user->name,
                $user->email,
                $room->building->number,
                $room->room_Number,
                $bed->bed_number,
                $bookingRequest->note_admin
            );

            \Mail::to($user->email)->send($mail);

            \Log::info('تم إرسال إيميل القبول بنجاح إلى: ' . $user->email);

            return back()->with('success', "تم قبول الطلب وإرسال إيميل للمستخدم بنجاح! المبنى: {$room->building->number} | الغرفة: {$room->room_Number} | السرير: {$bed->bed_number}");

        } catch (\Exception $mailException) {
            \Log::error('فشل إرسال إيميل القبول للمستخدم: ' . $user->email . ' - الخطأ: ' . $mailException->getMessage());

            return back()->with('warning', "تم قبول الطلب بنجاح! لكن فشل إرسال الإيميل. المبنى: {$room->building->number} | الغرفة: {$room->room_Number} | السرير: {$bed->bed_number}");
        }

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
    }
}


public function rejectRequest(Request $request, $id)
{
    $validated = $request->validate([
        'note_admin' => ['required', 'string', 'max:500'],
    ], [
        'note_admin.required' => 'يجب كتابة سبب الرفض',
    ]);

    DB::beginTransaction();

    try {
        $bookingRequest = bookingrequst::with('user')->findOrFail($id);

        $bookingRequest->update([
            'statusbooking' => 'unacceptable',
            'note_admin' => $validated['note_admin'],
        ]);

        // **جديد: إرسال إيميل الرفض**
        try {
            \Mail::to($bookingRequest->user->email)->send(new \App\Mail\BookingRejectedMail($bookingRequest->fresh()));
        } catch (\Exception $mailException) {
            // في حالة فشل الإرسال
            \Log::error('فشل إرسال إيميل الرفض: ' . $mailException->getMessage());

            DB::commit();

            return back()->with('warning', 'تم رفض الطلب بنجاح لكن فشل إرسال الإيميل للمستخدم');
        }

        DB::commit();

        return back()->with('success', 'تم رفض الطلب وإرسال إيميل للمستخدم بنجاح');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
    }
}

    /**
     * البحث عن غرفة متاحة
     */
    private function findAvailableRoom($buildingId, $requiredCapacity)
    {
        $room = rooms::where('building_id', $buildingId)
            ->where('count_beds', $requiredCapacity)
            ->where('availablebeds', '>', 0)
            ->where('status', 'available')
            ->orderBy('availablebeds', 'desc')
            ->first();

        if (!$room && $requiredCapacity == 1) {
            $room = rooms::where('building_id', $buildingId)
                ->where('count_beds', 2)
                ->where('availablebeds', 2)
                ->where('status', 'available')
                ->first();

            if ($room) {
                beds::where('room_id', $room->id)
                    ->where('bed_number', 'B2')
                    ->update(['status' => 'unavailable']);

                $room->update([
                    'count_beds' => 1,
                    'availablebeds' => 1,
                    'max_capacity' => 1,
                ]);
            }
        }

        return $room;
    }

    /**
     * تحديد سعة الغرفة المطلوبة
     */
    private function getRequiredRoomCapacity($user)
    {
        $userTypeName = $user->usertype->name;

        if ($userTypeName === 'student') {
            return 4;
        }

        if (in_array($userTypeName, ['employee', 'doctor'])) {
            if ($user->maritd_status === 'married') {
                return 1;
            }
            return 2;
        }

        return 2;
    }

    /**
     * توزيع تلقائي جماعي
     */
    public function autoAssignAll(Request $request)
    {
        DB::beginTransaction();

        try {
            $userType = $request->input('user_type', 'student');

            $pendingRequests = bookingrequst::with(['user.usertype', 'building'])
                ->where('statusbooking', 'pending')
                ->whereHas('user.usertype', fn($q) => $q->where('name', $userType))
                ->orderBy('created_at', 'asc')
                ->get();

            $successCount = 0;
            $failCount = 0;

            foreach ($pendingRequests as $bookingRequest) {
                try {
                    $user = $bookingRequest->user;
                    $requiredCapacity = $this->getRequiredRoomCapacity($user);
                    $room = $this->findAvailableRoom($bookingRequest->building_id, $requiredCapacity);

                    if ($room) {
                        $bed = beds::where('room_id', $room->id)
                            ->where('status', 'available')
                            ->whereNull('user_id')
                            ->first();

                        if ($bed) {
                            $bed->update([
                                'user_id' => $user->id,
                                'status' => 'unavailable',
                            ]);

                            $room->decrement('availablebeds');
                            $room->increment('current_occupancy');

                            if ($room->availablebeds == 0) {
                                $room->update(['status' => 'unavailable']);
                            }

                            $bookingRequest->update([
                                'statusbooking' => 'accept',
                                'note_admin' => "توزيع تلقائي - المبنى {$room->building->number} | الغرفة {$room->room_Number} | السرير {$bed->bed_number}",
                            ]);

                            $successCount++;
                        } else {
                            $failCount++;
                        }
                    } else {
                        $failCount++;
                    }
                } catch (\Exception $e) {
                    $failCount++;
                    continue;
                }
            }

            DB::commit();

            return back()->with('success', "التوزيع التلقائي: ✅ {$successCount} نجح | ❌ {$failCount} فشل");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }
}
