<x-layout>
    <x-slot:heading>
        Careers Page
    </x-slot:heading>

    <div>
        @foreach($careers as $career)
            <a href="/careers/{{ $career['id'] }}" class="bg-white p-6 rounded-lg shadow-md block mb-5">
                <div class="font-bold">{{ $career->employer->name }}</div>
                <b>{{ $career['title'] }}:</b> {{ $career['salary'] }}
            </a>
        @endforeach

        <div>{{ $careers->links() }}</div>
    </div>
</x-layout>