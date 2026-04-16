@extends('admin.layouts.app')

@section('title', 'طلبات الدكاترة')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">طلبات الدكاترة</h1>
        <p class="text-gray-600 mt-1">إدارة ومراجعة طلبات حجز الدكاترة</p>
    </div>

    <form method="POST" action="{{ route('admin.requests.auto_assign') }}" onsubmit="return confirm('هل تريد توزيع جميع طلبات الدكاترة تلقائياً؟')">
        @csrf
        <input type="hidden" name="user_type" value="doctor">
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition shadow-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            توزيع تلقائي
        </button>
    </form>
</div>

<!-- فلاتر -->
<div class="bg-white rounded-xl shadow-sm p-6 mb-6">
    <form method="GET" action="{{ route('admin.requests.doctors') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">حالة الطلب</label>
                <select name="status" class="w-full border-gray-300 rounded-lg">
                    <option value="">الكل</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>معلق</option>
                    <option value="accept" {{ request('status') == 'accept' ? 'selected' : '' }}>مقبول</option>
                    <option value="unacceptable" {{ request('status') == 'unacceptable' ? 'selected' : '' }}>مرفوض</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">الجنس</label>
                <select name="gender" class="w-full border-gray-300 rounded-lg">
                    <option value="">الكل</option>
                    <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                    <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">الحالة الاجتماعية</label>
                <select name="marital_status" class="w-full border-gray-300 rounded-lg">
                    <option value="">الكل</option>
                    <option value="single" {{ request('marital_status') == 'single' ? 'selected' : '' }}>أعزب</option>
                    <option value="married" {{ request('marital_status') == 'married' ? 'selected' : '' }}>متزوج</option>
                </select>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">🔍 بحث</button>
            <a href="{{ route('admin.requests.doctors') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg">↻ إعادة تعيين</a>
        </div>
    </form>
</div>

<!-- جدول الطلبات -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    @if($requests->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-500">لا توجد طلبات</p>
        </div>
    @else
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الاسم</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الكلية</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الجنس</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة الاجتماعية</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المبنى</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($requests as $request)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $request->id }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $request->user->name }}</div>
                            <div class="text-sm text-gray-500">{{ $request->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $request->user->faculty }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $request->user->gender == 'male' ? 'ذكر' : 'أنثى' }}
                        </td>
                        <td class="px-6 py-4">
                            @if($request->user->maritd_status == 'married')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">💍 متزوج</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">أعزب</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $request->building->number }}</td>
                        <td class="px-6 py-4">
                            @if($request->statusbooking == 'pending')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">⏳ معلق</span>
                            @elseif($request->statusbooking == 'accept')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">✓ مقبول</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">✗ مرفوض</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('admin.requests.show', $request->id) }}" class="text-blue-600 hover:text-blue-900">
                                عرض التفاصيل →
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="px-4 py-3 border-t">
            {{ $requests->links() }}
        </div>
    @endif
</div>
@endsection
