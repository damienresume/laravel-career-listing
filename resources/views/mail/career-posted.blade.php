<h2>{{ $career->title }}</h2>

<p>Congrats! Your career is now on our website.</p>

<p>
    <a href="{{ url('/careers/' . $career->id) }}">View Your Career Listing</a>
</p>