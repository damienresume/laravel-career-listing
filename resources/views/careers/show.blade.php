<x-layout>
    <x-slot:heading>
        Career Page
    </x-slot:heading>

    <h2 class="font-bold text-lg">{{ $career->employer->name ?? '' }}</h2>
    <h2 class="font-bold text-lg">{{ $career->title ?? '' }}</h2>
    <p>This role pays {{ $career->salary ?? '' }} per year</p>

    @can('edit', $career)
        <p class="mt-6">
            <x-button href="/careers/{{ $career->id }}/edit">Edit Job</x-button>
        </p>
    @endcan
</x-layout>