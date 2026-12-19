@props(['flush' => false])

<div {{ $attributes->class(['bg-white rounded-xl shadow-sm border border-gray-200', 'p-6' => ! $flush]) }}>
    {{ $slot }}
</div>