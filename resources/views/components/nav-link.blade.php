@props(['active' => 'false'])

<a class="{{ $active ? 'bg-white bg-opacity-20 text-white' : 'text-indigo-100 hover:bg-white hover:bg-opacity-10 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition duration-150 ease-in-out" 
    aria-current="{{ $active ? 'page' : 'false' }}"
    {{ $attributes }}
>{{ $slot }}</a>
