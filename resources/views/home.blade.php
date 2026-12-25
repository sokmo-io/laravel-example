<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/home.css">
</head>
<body>
    <main>
        <header>
            <p class="host">{{ request()->getHost() }}</p>
            {{-- Change this line, commit and push. --}}
            <h1>Your app is live</h1>
            <p class="lead">A push to GitHub became this page.</p>
        </header>

        <ul class="checks">
            <x-check :ok="$secure" title="HTTPS">
                {{ $secure ? 'This page came over HTTPS.' : 'This page did not come over HTTPS, which is normal on your own computer.' }}
            </x-check>
            <x-check :ok="$greeting !== null" title="Database">
                @if ($greeting !== null)
                    “{{ $greeting }}”, written by a migration.
                @else
                    The database did not answer. The log of the app says why.
                @endif
            </x-check>
            <x-check :ok="true" title="PHP {{ $php }}">
                The version you chose for this site.
            </x-check>
        </ul>

        <section aria-labelledby="next">
            <h2 id="next">Now change it</h2>
            <ol>
                <li>Open <code>resources/<wbr>views/<wbr>home.blade.php</code> in your repository.</li>
                <li>Write another headline, commit and push.</li>
                <li>Reload this page once the deploy is done.</li>
            </ol>
        </section>

        <footer>
            <span>A Laravel app to try <a href="https://sokmo.io">Sokmo</a> with.</span>
            <a href="https://github.com/sokmo-io/laravel-example">Source on GitHub</a>
        </footer>
    </main>
</body>
</html>
