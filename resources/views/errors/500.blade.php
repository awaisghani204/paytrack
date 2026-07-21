@extends('errors.layout')

@section('title', 'Server Error')

@section('content')
    <div class="mb-4">
        <span class="font-bold text-6xl text-navy opacity-20">500</span>
    </div>
    <h2 class="text-xl font-bold text-gray-900 mb-2">Something Went Wrong</h2>
    <p class="text-sm text-gray-500 mb-6">
        We encountered an unexpected error. Please try again in a moment. If the problem persists, contact your administrator.
    </p>
    <div class="flex justify-center">
        <a href="/dashboard" class="inline-flex justify-center items-center rounded-lg border border-transparent bg-navy px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-navy-dark focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2">
            Return to Dashboard
        </a>
    </div>
@endsection
