<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Admin sign in — Wallet</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/birchlabs-logo.svg') }}">
    {{--
        Own document rather than layouts.site: this page is a full-height split layout with a
        light palette. CSS stays inline for the same reason as there (no CDN or Vite build).
        Photo: "Maldives tropical island" by Ishan @seefromthesky, CC0, via Wikimedia Commons:
        https://commons.wikimedia.org/wiki/File:Maldives_tropical_island_(Unsplash).jpg
    --}}
    <style>
        :root {
            --text: #10212b;
            --muted: #55666f;
            --line: #87969e;
            --accent: #0b6e8f;
            --accent-dark: #095973;
            --danger: #a3180f;
            --danger-bg: #fdf0ee;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            grid-template-columns: 1fr;
            background: #fff;
            color: var(--text);
            font: 400 16px/1.5 "Hanken Grotesk", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
        .panel { display: flex; flex-direction: column; padding: 1.5rem; }
        .brand { display: flex; align-items: center; gap: .6rem; font-size: 1.15rem; font-weight: 700; letter-spacing: -.01em; }
        .brand img { display: block; }
        main { width: 100%; max-width: 360px; margin: auto; padding: 3rem 0; }
        h1 { margin: 0 0 .35rem; font-size: 1.85rem; line-height: 1.2; letter-spacing: -.02em; }
        .lead { margin: 0 0 2rem; color: var(--muted); }
        .errors {
            margin-bottom: 1.5rem; padding: .75rem 1rem; border-radius: .5rem;
            background: var(--danger-bg); color: var(--danger); font-size: .9rem;
        }
        .errors ul { margin: 0; padding: 0; list-style: none; }

        /* The label sits on the input's border. */
        .field { position: relative; margin-bottom: 1.5rem; }
        .field label {
            position: absolute; top: -.6rem; left: .75rem; padding: 0 .35rem;
            background: #fff; color: var(--muted); font-size: .8rem; line-height: 1.2rem;
        }
        .field input {
            width: 100%; height: 3.25rem; padding: 0 1rem;
            border: 1px solid var(--line); border-radius: .5rem;
            background: #fff; color: var(--text); font: inherit;
        }
        .field input:focus { outline: 2px solid var(--accent); outline-offset: -1px; border-color: var(--accent); }
        .field:focus-within label { color: var(--accent); }
        .field input#password { padding-right: 4.5rem; }
        .toggle {
            position: absolute; top: .375rem; right: .375rem; height: 2.5rem; padding: 0 .75rem;
            border: 0; border-radius: .35rem; background: transparent; color: var(--accent);
            font: inherit; font-size: .85rem; font-weight: 600; cursor: pointer;
        }
        .toggle:hover { background: #eaf4f7; }

        .check { display: flex; align-items: center; gap: .6rem; margin-bottom: 1.5rem; }
        .check input { width: 1.1rem; height: 1.1rem; margin: 0; accent-color: var(--accent); }
        .submit {
            width: 100%; height: 3.25rem; border: 0; border-radius: .5rem;
            background: var(--accent); color: #fff; font: inherit; font-weight: 600; cursor: pointer;
        }
        .submit:hover { background: var(--accent-dark); }
        .toggle:focus-visible, .check input:focus-visible, .submit:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .photo { display: none; }

        /* The photo is only downloaded where there is room to show it. */
        @media (min-width: 860px) {
            body { grid-template-columns: 1fr 1fr; }
            .panel { padding: 2rem 2.5rem; }
            .photo {
                display: block;
                background: #5cc3dc url("{{ asset('images/login-ocean.webp') }}") center / cover no-repeat;
            }
        }
    </style>
</head>
<body>
<div class="panel">
    <header class="brand">
        <img src="{{ asset('images/birchlabs-logo.svg') }}" alt="" width="36" height="36">
        <span>BirchLabs</span>
    </header>

    <main>
        <h1>Sign in to Wallet</h1>
        <p class="lead">Admin dashboard</p>

        @if ($errors->any())
            <div class="errors" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" required autofocus
                       autocomplete="username" autocapitalize="off" spellcheck="false"
                       value="{{ old('email') }}">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
                <button class="toggle" type="button" aria-controls="password" aria-label="Show password" hidden>Show</button>
            </div>

            <div class="check">
                <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                <label for="remember">Remember me</label>
            </div>

            <button class="submit" type="submit">Sign in</button>
        </form>
    </main>
</div>
<div class="photo" aria-hidden="true"></div>

<script>
    // Hidden until now so the button never shows without the script that makes it work.
    const toggle = document.querySelector('.toggle');
    const password = document.getElementById('password');
    toggle.hidden = false;
    toggle.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggle.textContent = show ? 'Hide' : 'Show';
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
</script>
</body>
</html>
