@extends('layouts.app', ['title' => 'Admin sign in'])

@section('content')
<main class="auth-shell">
    <div class="ambient ambient-one"></div>
    <div class="ambient ambient-two"></div>

    <section class="auth-panel" aria-labelledby="login-title">
        <div class="brand-lockup">
            <img src="{{ asset('images/lk-logo.svg') }}" alt="L&amp;K Industries Philippines, Inc." class="brand-logo">
            <span class="portal-label">ADMIN PORTAL</span>
        </div>

        <div class="auth-copy">
            <p class="eyebrow">Welcome back</p>
            <h1 id="login-title">Sign in to continue</h1>
            <p class="intro">Manage your workspace with a secure, simple dashboard built for your team.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="login-form">
            @csrf

            <div class="field-group">
                <label for="username">Username</label>
                <div class="input-wrap">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="field-icon"><path d="M20 21a8 8 0 0 0-16 0M12 13a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/></svg>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" placeholder="Enter your username" required autofocus>
                </div>
            </div>

            <div class="field-group">
                <div class="field-heading">
                    <label for="password">Password</label>
                    <span class="field-hint">Keep it private</span>
                </div>
                <div class="input-wrap">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="field-icon"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                    <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required>
                    <button type="button" class="password-toggle" data-password-toggle aria-label="Show password">Show</button>
                </div>
            </div>

            <button type="submit" class="primary-button">
                <span>Sign in to dashboard</span>
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h13M13 6l6 6-6 6"/></svg>
            </button>
        </form>

        <p class="support-note"><span class="status-dot"></span> Secure access for authorized administrators</p>
    </section>

    <aside class="auth-aside" aria-label="Portal introduction">
        <div class="aside-content">
            <span class="aside-kicker">L&amp;K Industries Philippines, Inc.</span>
            <h2>Make every<br><em>record</em> count.</h2>
            <p>A calm, focused space for keeping your operations organized and moving forward.</p>
        </div>
        <div class="aside-footer"><span>01</span><span class="footer-line"></span><span>ADMINISTRATION</span></div>
    </aside>
</main>
@endsection
