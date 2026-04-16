@extends('admin.layouts.app')

@section('title', 'تفاصيل الطلب #' . $request->id)

@section('content')
<div class="mb-6">
    <a href="javascript:history.back()" class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-2 mb-4">
        ← رجوع للقائمة
    </a>
    <h1 class="text-3xl font-bold text-gray-800">تفاصيل الطلب #{{ $request->id }}</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- معلومات المستخدم -->
    <div class="lg:col-span-2 space-y-6">

        <!-- البيانات الشخصية -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                البيانات الشخصية
            </h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">الاسم الكامل</p>
                    <p class="font-medium text-gray-900">{{ $request->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">البريد الإلكتروني</p>
                    <p class="font-medium text-gray-900">{{ $request->user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">رقم الهاتف</p>
                    <p class="font-medium text-gray-900">{{ $request->user->phone }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">الرقم الوطني</p>
                    <p class="font-medium text-gray-900">{{ $request->user->nationalityID }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">الجنس</p>
                    <p class="font-medium text-gray-900">{{ $request->user->gender == 'male' ? 'ذكر' : 'أنثى' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">الحالة الاجتماعية</p>
                    <p class="font-medium text-gray-900">{{ $request->user->maritd_status == 'single' ? 'أعزب' : 'متزوج' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">الكلية</p>
                    <p class="font-medium text-gray-900">{{ $request->user->faculty }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">نوع المستخدم</p>
                    <p class="font-medium text-gray-900">
                        @if($request->user->usertype->name == 'student') طالب
                        @elseif($request->user->usertype->name == 'employee') موظف
                        @else دكتور
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- بيانات الطالب -->
        @if($request->user->usertype->name == 'student' && $request->user->student)
            <div class="bg-blue-50 rounded-xl shadow-sm p-6 border-r-4 border-blue-500">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    بيانات الطالب
                </h3>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-blue-600">الرقم الجامعي</p>
                        <p class="font-bold text-gray-900">{{ $request->user->student->unversitynumber }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-blue-600">المستوى الدراسي</p>
                        <p class="font-bold text-gray-900">السنة {{ $request->user->student->studentLevel }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-blue-600">الحالة الأكاديمية</p>
                        <p class="font-bold text-gray-900">
                            @if($request->user->student->academicstatus == 'freshman') مستجد
                            @elseif($request->user->student->academicstatus == 'passed') قديم (ناجح)
                            @else قديم (راسب)
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- تفاصيل الحجز -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                تفاصيل الحجز
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">السنة الأكاديمية</p>
                    <p class="font-medium text-gray-900">{{ $request->academicYear->yearname }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">المبنى المطلوب</p>
                    <p class="font-medium text-gray-900">مبنى {{ $request->building->number }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">تاريخ التقديم</p>
                    <p class="font-medium text-gray-900">{{ $request->created_at->format('Y-m-d H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">حالة الطلب</p>
                    <p class="font-medium">
                        @if($request->statusbooking == 'pending')
                            <span class="text-yellow-600">⏳ معلق</span>
                        @elseif($request->statusbooking == 'accept')
                            <span class="text-green-600">✓ مقبول</span>
                        @else
                            <span class="text-red-600">✗ مرفوض</span>
                        @endif
                    </p>
                </div>
            </div>

            @if($request->note_admin)
                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-600 font-medium">ملاحظة الأدمن:</p>
                    <p class="text-gray-800 mt-1">{{ $request->note_admin }}</p>
                </div>
            @endif
        </div>

        <!-- ======================================= -->
        <!-- قسم OCR - تحليل الهوية بالذكاء الاصطناعي -->
        <!-- ======================================= -->
        @php
            $idDocs = $request->documentations->whereIn('DocumentType', ['national_id1', 'national_id2'])->first();
        @endphp

        @if($idDocs && $idDocs->ocr_confidence !== null)
            <div class="bg-white rounded-xl shadow-sm p-6 border-r-4
                @if($idDocs->ocr_confidence_color == 'green') border-green-500
                @elseif($idDocs->ocr_confidence_color == 'yellow') border-yellow-500
                @else border-red-500 @endif">

                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2v-4M9 21H5a2 2 0 01-2-2v-4m0 0h18"/>
                    </svg>
                    🤖 تحليل الهوية بالذكاء الاصطناعي
                </h3>

                <!-- نسبة الثقة -->
                <div class="mb-5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-600">نسبة التطابق</span>
                        <span class="text-lg font-bold
                            @if($idDocs->ocr_confidence_color == 'green') text-green-600
                            @elseif($idDocs->ocr_confidence_color == 'yellow') text-yellow-600
                            @else text-red-600 @endif">
                            {{ $idDocs->ocr_confidence }}%
                            &nbsp;—&nbsp;
                            <span class="px-3 py-1 rounded-full text-sm
                                @if($idDocs->ocr_confidence_color == 'green') bg-green-100 text-green-800
                                @elseif($idDocs->ocr_confidence_color == 'yellow') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $idDocs->ocr_confidence_label }}
                            </span>
                        </span>
                    </div>
                    <!-- شريط التقدم -->
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="h-3 rounded-full transition-all
                            @if($idDocs->ocr_confidence_color == 'green') bg-green-500
                            @elseif($idDocs->ocr_confidence_color == 'yellow') bg-yellow-500
                            @else bg-red-500 @endif"
                            style="width: {{ $idDocs->ocr_confidence }}%">
                        </div>
                    </div>
                </div>

                <!-- البيانات المستخرجة مقابل بيانات المستخدم -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">

                    <!-- الاسم -->
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">الاسم المستخرج من الهوية</p>
                        <p class="font-bold text-gray-900 text-lg">
                            {{ $idDocs->ocr_full_name ?? '—' }}
                        </p>
                        <hr class="my-2 border-gray-200">
                        <p class="text-xs text-gray-500 mb-1">الاسم المُدخل في النظام</p>
                        <p class="text-sm text-gray-700">{{ $request->user->name }}</p>
                    </div>

                    <!-- النسبة -->
                    {{-- <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">النسبة المستخرجة من الهوية</p>
                        <p class="font-bold text-gray-900 text-lg">
                            {{ $idDocs->ocr_family_name ?? '—' }}
                        </p>
                        <hr class="my-2 border-gray-200">
                        <p class="text-xs text-gray-500 mb-1">الكلية المُدخلة في النظام</p>
                        <p class="text-sm text-gray-700">{{ $request->user->faculty }}</p>
                    </div> --}}

                    <!-- الرقم الوطني -->
                    <div class="p-4 rounded-lg
                        @if($idDocs->ocr_national_id && $idDocs->ocr_national_id == $request->user->nationalityID)
                            bg-green-50 border border-green-200
                        @elseif($idDocs->ocr_national_id)
                            bg-red-50 border border-red-200
                        @else
                            bg-gray-50
                        @endif">
                        <p class="text-xs text-gray-500 mb-1">الرقم الوطني المستخرج</p>
                        <p class="font-bold text-gray-900 text-lg font-mono">
                            {{ $idDocs->ocr_national_id ?? '—' }}
                        </p>
                        <hr class="my-2 border-gray-200">
                        <p class="text-xs text-gray-500 mb-1">الرقم الوطني المُدخل في النظام</p>
                        <p class="text-sm font-mono text-gray-700">{{ $request->user->nationalityID }}</p>

                        @if($idDocs->ocr_national_id)
                            @if($idDocs->ocr_national_id == $request->user->nationalityID)
                                <p class="text-xs text-green-600 font-bold mt-2">✓ متطابق</p>
                            @else
                                {{-- <p class="text-xs text-red-600 font-bold mt-2">✗ غير متطابق</p> --}}
                            @endif
                        @endif
                    </div>
                </div>

                <!-- عرض صورة الهوية -->
                <div class="mt-4">
                    <p class="text-sm font-medium text-gray-600 mb-2">صورة الهوية:</p>
                    <a href="{{ Storage::url($idDocs->filePath) }}" target="_blank">
                        <img src="{{ Storage::url($idDocs->filePath) }}"
                             alt="صورة الهوية"
                             class="max-h-48 rounded-lg border border-gray-200 hover:opacity-90 transition cursor-pointer">
                    </a>
                    <p class="text-xs text-gray-400 mt-1">اضغط على الصورة لعرضها بالحجم الكامل</p>
                </div>

                <!-- النص الخام (قابل للطي) -->
                @if($idDocs->ocr_raw_text)
                    <details class="mt-4">
                        <summary class="text-sm text-gray-500 cursor-pointer hover:text-gray-700">
                            عرض النص الخام المستخرج ▼
                        </summary>
                        <div class="mt-2 p-3 bg-gray-100 rounded-lg text-xs text-gray-600 font-mono leading-relaxed" dir="rtl">
                            {{ $idDocs->ocr_raw_text }}
                        </div>
                    </details>
                @endif
            </div>

        @elseif($request->documentations->whereIn('DocumentType', ['national_id1', 'national_id2'])->isNotEmpty())
            <!-- الهوية موجودة لكن OCR لم يعمل -->
            <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-200">
                <p class="text-yellow-700 text-sm">⚠️ تم رفع صورة الهوية لكن لم يتم تحليلها بعد (خدمة OCR غير متاحة وقت الرفع)</p>
            </div>
        @endif

        <!-- الوثائق الكاملة -->
        @if($request->documentations->isNotEmpty())
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    جميع الوثائق المرفقة
                </h3>
                <div class="space-y-2">
                    @foreach($request->documentations as $doc)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                <div>
                                    <span class="text-sm font-medium text-gray-700">{{ $doc->DocumentType }}</span>
                                    @if($doc->ocr_confidence !== null)
                                        <span class="mr-2 text-xs px-2 py-0.5 rounded-full
                                            @if($doc->ocr_confidence_color == 'green') bg-green-100 text-green-700
                                            @elseif($doc->ocr_confidence_color == 'yellow') bg-yellow-100 text-yellow-700
                                            @else bg-red-100 text-red-700 @endif">
                                            🤖 {{ $doc->ocr_confidence }}%
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ Storage::url($doc->filePath) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                عرض →
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

    <!-- لوحة الإجراءات -->
    <div class="space-y-6">

        @if($request->statusbooking == 'pending')
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-green-700 mb-4">✓ قبول الطلب</h3>
                <form method="POST" action="{{ route('admin.requests.accept', $request->id) }}" onsubmit="return confirm('هل أنت متأكد من قبول هذا الطلب؟')">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">ملاحظة (اختياري)</label>
                        <textarea name="note_admin" rows="3" class="w-full border-gray-300 rounded-lg" placeholder="أضف ملاحظة..."></textarea>
                    </div>
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition">
                        قبول وتوزيع تلقائي
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-red-700 mb-4">✗ رفض الطلب</h3>
                <form method="POST" action="{{ route('admin.requests.reject', $request->id) }}" onsubmit="return confirm('هل أنت متأكد من رفض هذا الطلب؟')">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">سبب الرفض <span class="text-red-500">*</span></label>
                        <textarea name="note_admin" rows="3" class="w-full border-gray-300 rounded-lg" placeholder="اكتب سبب الرفض..." required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg transition">
                        رفض الطلب
                    </button>
                </form>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">حالة الطلب</h3>
                @if($request->statusbooking == 'accept')
                    <div class="text-center py-4">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-3">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <p class="text-green-700 font-bold">تم قبول الطلب</p>
                    </div>
                @else
                    <div class="text-center py-4">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-3">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                        <p class="text-red-700 font-bold">تم رفض الطلب</p>
                    </div>
                @endif
            </div>
        @endif

        <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
            <h4 class="font-bold text-blue-900 mb-2">💡 معلومة</h4>
            <p class="text-sm text-blue-700">
                @if($request->user->usertype->name == 'student')
                    الطلاب يحتاجون إلى غرفة بـ 4 أسرّة
                @elseif($request->user->maritd_status == 'married')
                    المتزوجين يحتاجون إلى غرفة خاصة (1 سرير)
                @else
                    العزّاب يحتاجون إلى غرفة مشتركة (2 سرير)
                @endif
            </p>
        </div>
    </div>
</div>
@endsection
