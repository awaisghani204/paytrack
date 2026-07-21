@extends('errors.layout')

@section('title', 'Access Denied')

@section('content')
    <div class="mb-4">
        <span class="font-bold text-6xl text-navy opacity-20">403</span>
    </div>
    <h2 class="text-xl font-bold text-gray-900 mb-2">Access Denied</h2>
    <p class="text-sm text-gray-500 mb-6">
        {{ $exception->getMessage() ?: "You don't have permission to view this page. If you believe this is a mistake, contact your HR administrator." }}
    </p>
    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <button onclick="history.back()" class="inline-flex justify-center items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2">
            Go Back
        </button>
        <a href="/dashboard" class="inline-flex justify-center items-center rounded-lg border border-transparent bg-navy px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-navy-dark focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2">
            Return to Dashboard
        </a>
    </div>
@endsection
