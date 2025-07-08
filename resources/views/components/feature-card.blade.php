@props(['title', 'color'])

@php
  $bgColorClasses = [
    'purple' => 'bg-purple-600',
    'indigo' => 'bg-indigo-600',
    'blue' => 'bg-blue-600',
  ];
@endphp

<div class="overflow-hidden rounded-lg shadow-lg {{ $bgColorClasses[$color] }} text-white">
  <div class="px-4 py-5 sm:p-6">
    <h3 class="text-lg font-medium">
      {{ $title }}
    </h3>
    <ul class="mt-4 space-y-4">
      {{ $slot }}
    </ul>
  </div>
</div>

