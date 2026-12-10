@props(['path' => null])

<img src="{{ asset($path) }}" {{ $attributes->merge(['alt' => 'VALYNK']) }}>
