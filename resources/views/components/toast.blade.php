@props(['type' => 'info', 'message'])

@php
    $colors = [
        'info' => 'bg-blue-500',
        'success' => 'bg-green-500',
        'error' => 'bg-red-500',
        'warning' => 'bg-yellow-500',
    ];
    $color = $colors[$type] ?? $colors['info'];
@endphp

<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
     class="{{ $color }} text-white px-6 py-4 border-0 rounded relative mb-4 shadow-lg flex items-center justify-between">
    <span class="inline-block align-middle mr-8">
        {{ $message }}
    </span>
    <button class="absolute bg-transparent text-2xl font-semibold leading-none right-0 top-0 mt-4 mr-6 outline-none focus:outline-none" @click="show = false">
        <span>×</span>
    </button>
</div>
