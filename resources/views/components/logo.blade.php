@props([
    'variant' => 'full', // 'full' or 'icon'
    'height' => 42,
    'class' => ''
])

@if($variant === 'icon')
    <img src="{{ asset('images/logo-icon.svg') }}" alt="Logo SIPEJA" height="{{ $height }}" class="{{ $class }}">
@else
    <img src="{{ asset('images/logo.svg') }}" alt="Logo SIPEJA" height="{{ $height }}" class="{{ $class }}">
@endif
