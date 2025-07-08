<a {{ $attributes->merge(['class' => 'rounded-md bg-gradient-to-r from-purple-600 to-indigo-500 px-5 py-2.5 text-sm font-semibold 
    text-white shadow-md hover:from-purple-700 hover:to-indigo-600 active:from-purple-800 active:to-indigo-700 
    focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-purple-500 focus-visible:ring-offset-2 
    transition-all duration-150 ease-in-out']) }}
    >{{$slot}}</a>
