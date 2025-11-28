@php
$typeClass = $type === 'success' ? 'alert-success' : 'alert-info';
@endphp

<div {{ $attributes->merge(['class' => 'alert ' . $typeClass]) }}>
    @if($message)
        <strong>{{ $message }}</strong> —
    @endif

    {{ $slot }}
</div>
