@props(['tone' => 'info'])

<div role="status" {{ $attributes->merge(['class' => 'notice notice-'.$tone]) }}>{{ $slot }}</div>
