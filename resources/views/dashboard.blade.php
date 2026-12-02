@extends('layouts.main')

@section('title', 'Dashboard - LibLove')

@section('content')
<div class="container py-4">
    <h1>Dashboard</h1>

    <h2>{{ $user->name }}</h2>
    <p>{{ $user->email }}</p>
    <p>Role: {{ $user->role }}</p>

    @if ($user->avatar)
        <img src="{{ $user->avatar }}" alt="Avatar" width="80">
    @endif

    <h3 class="mt-4">Notifikasi</h3>

    @if ($user->unreadNotifications->count() > 0)
        <form method="POST" action="{{ route('notifikasi.baca') }}">
            @csrf
            <button type="submit">Tandai semua dibaca</button>
        </form>
    @endif

    @forelse ($notifikasi as $n)
        <p>
            {{ $n->data['pesan'] ?? 'Notifikasi baru' }}
            — {{ $n->created_at->diffForHumans() }}
        </p>
    @empty
        <p>Belum ada notifikasi.</p>
    @endforelse
</div>
@endsection