@props(['size' => 'h-9 w-auto'])

<img src="{{ asset('images/logo.png') }}"
     alt="{{ config('app.name', 'PRISMA') }}"
     width="696"
     height="858"
     {{ $attributes->merge(['class' => 'object-contain shrink-0 ' . $size]) }}>
