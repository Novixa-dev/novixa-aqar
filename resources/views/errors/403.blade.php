@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'غير مصرح بالوصول' : 'Access Denied')

@section('content')
    <div class="site-container flex flex-col items-center justify-center min-h-[60vh] py-16 text-center">
        <p class="text-7xl font-bold tracking-tight text-gray-400 dark:text-gray-500">{{ app()->getLocale() === 'ar' ? '٤٠٣' : '403' }}</p>
        <h1 class="mt-4 text-2xl font-semibold text-gray-900 dark:text-white">
            {{ app()->getLocale() === 'ar' ? 'غير مصرح بالوصول' : 'Access Denied' }}
        </h1>
        <p class="mt-3 max-w-md text-gray-600 dark:text-gray-400">
            {{ app()->getLocale() === 'ar'
                ? 'ليس لديك صلاحية للوصول إلى هذه الصفحة.'
                : 'You do not have permission to access this page.' }}
        </p>
        <div class="mt-8">
            <a href="{{ route('home') }}" class="inline-flex items-center rounded-lg bg-[#8C7869] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#7A6759] focus:outline-none focus:ring-2 focus:ring-[#8C7869] focus:ring-offset-2 dark:focus:ring-offset-gray-900">
                {{ app()->getLocale() === 'ar' ? 'العودة للرئيسية' : 'Back to Home' }}
            </a>
        </div>
    </div>
@endsection
