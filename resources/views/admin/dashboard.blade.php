@extends('admin.layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">لوحة التحكم الرئيسية</h1>
    <p class="text-gray-600 mt-2">مرحباً {{ Auth::guard('admin')->user()->name }}، إليك ملخص النظام</p>
</div>

<!-- إحصائيات سريعة -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- إجمالي الطلبات -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-r-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">إجمالي الطلبات</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_requests'] }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-lg">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- الطلبات المعلقة -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-r-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">طلبات معلقة</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['pending_requests'] }}</p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-lg">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- الطلبات المقبولة -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-r-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">طلبات مقبولة</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['accepted_requests'] }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-lg">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- الطلبات المرفوضة -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-r-4 border-red-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">طلبات مرفوضة</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['rejected_requests'] }}</p>
            </div>
            <div class="bg-red-100 p-3 rounded-lg">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- إحصائيات المستخدمين -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- إحصائيات المستخدمين -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">توزيع المستخدمين</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                <span class="text-sm font-medium text-gray-700">👨‍🎓 الطلاب</span>
                <span class="text-xl font-bold text-blue-600">{{ $stats['total_students'] }}</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                <span class="text-sm font-medium text-gray-700">👔 الموظفين</span>
                <span class="text-xl font-bold text-green-600">{{ $stats['total_employees'] }}</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                <span class="text-sm font-medium text-gray-700">👨‍⚕️ الدكاترة</span>
                <span class="text-xl font-bold text-purple-600">{{ $stats['total_doctors'] }}</span>
            </div>
        </div>
    </div>

    <!-- إحصائيات الأسرّة -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">حالة الأسرّة</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <span class="text-sm font-medium text-gray-700">🛏️ إجمالي الأسرّة</span>
                <span class="text-xl font-bold text-gray-800">{{ $stats['total_beds'] }}</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                <span class="text-sm font-medium text-gray-700">✅ أسرّة متاحة</span>
                <span class="text-xl font-bold text-green-600">{{ $stats['available_beds'] }}</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                <span class="text-sm font-medium text-gray-700">🔴 أسرّة محجوزة</span>
                <span class="text-xl font-bold text-red-600">{{ $stats['occupied_beds'] }}</span>
            </div>
        </div>
    </div>
</div>

<!-- روابط سريعة -->
<div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="text-lg font-bold text-gray-800 mb-4">روابط سريعة</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('admin.requests.students') }}" class="flex items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
            <svg class="w-6 h-6 text-blue-600 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <span class="font-medium text-gray-700">طلبات الطلاب</span>
        </a>
        <a href="{{ route('admin.requests.employees') }}" class="flex items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition">
            <svg class="w-6 h-6 text-green-600 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span class="font-medium text-gray-700">طلبات الموظفين</span>
        </a>
        <a href="{{ route('admin.requests.doctors') }}" class="flex items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition">
            <svg class="w-6 h-6 text-purple-600 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span class="font-medium text-gray-700">طلبات الدكاترة</span>
        </a>
    </div>
</div>
@endsection
