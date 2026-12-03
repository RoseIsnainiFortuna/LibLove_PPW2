@extends('layouts.main')

@section('body_class', 'workspace-page')

@section('content')
<div class="workspace-shell">
    @include('layouts.sidebar')

    <main class="workspace-main">
        <header class="workspace-header">
            <div>
                <h1>@yield('workspace_title')</h1>
                <p>@yield('workspace_subtitle')</p>
            </div>

            @auth
                <a href="{{ route('profile') }}" class="workspace-user">
                    <span class="workspace-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="workspace-user-copy">
                        <small>{{ auth()->user()->role === 'admin' ? 'Admin LibLove' : 'Anggota LibLove' }}</small>
                        <strong>{{ auth()->user()->name }}</strong>
                    </span>
                    <span class="workspace-user-chevron" aria-hidden="true">⌄</span>
                </a>
            @else
                <a href="{{ url('/login') }}" class="workspace-login">Masuk</a>
            @endauth
        </header>

        @yield('workspace_content')
    </main>
</div>
@endsection
