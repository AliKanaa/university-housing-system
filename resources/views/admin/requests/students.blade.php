
@extends('admin.layouts.app')

@section('title', 'طلبات الطلاب')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">طلبات الطلاب</h1>
        <p class="text-gray-600 mt-1">إدارة ومراجعة طلبات حجز الطلاب</p>
    </div>

    <!-- زر التوزيع التلقائي -->
    <form method="POST" action="{{ route('admin.requests.auto_assign') }}" onsubmit="return confirm('هل تريد توزيع جميع الطلبات المعلقة تلقائياً؟')">
        @csrf
        <input type="hidden" name="user_type" value="student">
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition shadow-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            توزيع تلقائي للكل
        </button>
    </form>
</div>

<!-- فلاتر البحث -->
<div class="bg-white rounded-xl shadow-sm p-6 mb-6">
    <form method="GET" action="{{ route('admin.requests.students') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">

            <!-- حالة الطلب -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">حالة الطلب</label>
                <select name="status" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="">الكل</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>معلق</option>
                    <option value="accept" {{ request('status') == 'accept' ? 'selected' : '' }}>مقبول</option>
                    <option value="unacceptable" {{ request('status') == 'unacceptable' ? 'selected' : '' }}>مرفوض</option>
                </select>
            </div>


                        <!-- ✅ فلتر الأولوية الجديد -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">الأولوية</label>
                <select name="priority" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="all" {{ request('priority') == 'all' || !request('priority') ? 'selected' : '' }}>الكل</option>
                    <option value="priority_1" {{ request('priority') == 'priority_1' ? 'selected' : '' }}>🔴 الأولوية الأولى (تطبيقية)</option>
                    <option value="priority_2" {{ request('priority') == 'priority_2' ? 'selected' : '' }}>🟡 الأولوية الثانية (علوم)</option>
                    <option value="priority_3" {{ request('priority') == 'priority_3' ? 'selected' : '' }}>🟢 الأولوية الثالثة (أدبية)</option>
                </select>
            </div>


            <!-- الكلية -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">الكلية</label>
                <select name="faculty" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="">الكل</option>
                    @foreach($faculties as $key => $value)
                        <option value="{{ $key }}" {{ request('faculty') == $key ? 'selected' : '' }}>{{ $value }}</option>
                    @endforeach
                </select>
            </div>

            <!-- الكلية -->
{{-- <div>
     <label class="block text-sm font-medium text-gray-700 mb-2">الكلية</label>
    <div class="grid grid-cols-2 gap-2">
        @foreach($faculties as $key => $value)
            <label class="flex items-center space-x-2">
                <input type="checkbox" name="faculty[]" value="{{ $key }}"
                    {{ is_array(request('faculty')) && in_array($key, request('faculty')) ? 'checked' : '' }}>
                <span>{{ $value }}</span>
            </label>
        @endforeach
    </div>
</div> --}}




            <!-- المستوى الدراسي -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">المستوى الدراسي</label>
                <select name="level" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="">الكل</option>
                    <option value="1" {{ request('level') == '1' ? 'selected' : '' }}>السنة الأولى</option>
                    <option value="2" {{ request('level') == '2' ? 'selected' : '' }}>السنة الثانية</option>
                    <option value="3" {{ request('level') == '3' ? 'selected' : '' }}>السنة الثالثة</option>
                    <option value="4" {{ request('level') == '4' ? 'selected' : '' }}>السنة الرابعة</option>
                    <option value="5" {{ request('level') == '5' ? 'selected' : '' }}>السنة الخامسة</option>
                </select>
            </div>

            <!-- الحالة الأكاديمية -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">الحالة الأكاديمية</label>
                <select name="academic_status" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="">الكل</option>
                    <option value="freshman" {{ request('academic_status') == 'freshman' ? 'selected' : '' }}>مستجد</option>
                    <option value="passed" {{ request('academic_status') == 'passed' ? 'selected' : '' }}>قديم (ناجح)</option>
                    <option value="failed" {{ request('academic_status') == 'failed' ? 'selected' : '' }}>قديم (راسب)</option>
                </select>
            </div>

            <!-- الجنس -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">الجنس</label>
                <select name="gender" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="">الكل</option>
                    <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                    <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                </select>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition">
                🔍 بحث
            </button>
            <a href="{{ route('admin.requests.students') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-medium transition">
                ↻ إعادة تعيين
            </a>
        </div>
    </form>
</div>

<!-- جدول الطلبات -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    @if($requests->isEmpty())
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">لا توجد طلبات</h3>
            <p class="mt-1 text-sm text-gray-500">لا توجد طلبات تطابق معايير البحث</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الاسم</th>

                         <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الأولوية</th>

                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الكلية</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">المستوى</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الحالة الأكاديمية</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">المبنى</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الحالة</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($requests as $request)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $request->id }}</td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                        <span class="text-blue-600 font-bold">{{ mb_substr($request->user->name, 0, 1) }}</span>
                                    </div>
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $request->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $request->user->email }}</div>
                                    </div>
                                </div>
                            </td>

                              <!-- ✅ أضف هنا - عمود الأولوية الجديد -->
            @php
                $priority = 'priority_3';
                if (array_key_exists($request->user->faculty, $prioritiesFaculties['priority_1'])) {
                    $priority = 'priority_1';
                } elseif (array_key_exists($request->user->faculty, $prioritiesFaculties['priority_2'])) {
                    $priority = 'priority_2';
                }
            @endphp

                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($priority == 'priority_1')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">🔴 أولوية 1</span>
                        @elseif($priority == 'priority_2')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">🟡 أولوية 2</span>
                        @else
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">🟢 أولوية 3</span>
                        @endif
                    </td>
                    <!-- ✅ انتهى -->

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $faculties[$request->user->faculty] ?? $request->user->faculty }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                السنة {{ $request->user->student->studentLevel }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($request->user->student->academicstatus == 'freshman')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">مستجد</span>
                                @elseif($request->user->student->academicstatus == 'passed')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">قديم (ناجح)</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">قديم (راسب)</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $request->building->number }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($request->statusbooking == 'pending')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">⏳ معلق</span>
                                @elseif($request->statusbooking == 'accept')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">✓ مقبول</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">✗ مرفوض</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('admin.requests.show', $request->id) }}" class="text-blue-600 hover:text-blue-900">
                                    عرض التفاصيل →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="bg-white px-4 py-3 border-t border-gray-200">
            {{ $requests->links() }}
        </div>
    @endif
</div>
@endsection
