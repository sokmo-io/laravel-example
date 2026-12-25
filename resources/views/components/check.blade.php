@props(['ok', 'title'])

<li @class(['check', 'bad' => ! $ok])>
    <svg viewBox="0 0 20 20" aria-hidden="true">
        @if ($ok)
            <path d="M5 10.5l3.2 3.2L15 7" />
        @else
            <path d="M10 5.5v5.5M10 14.2v.1" />
        @endif
    </svg>
    <div>
        <h2>{{ $title }}</h2>
        <p>{{ $slot }}</p>
    </div>
</li>
