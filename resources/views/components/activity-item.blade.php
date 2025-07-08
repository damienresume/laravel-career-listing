@props(['time', 'action'])

<div class="flex items-center space-x-4 py-2">
    <div class="flex-1">
        <p class="text-sm text-gray-800">{{ $action }}</p>
        <p class="text-xs text-gray-500">{{ $time }}</p>
    </div>
</div>
