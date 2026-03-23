@extends('layouts.app')

@section('title', $naslov)

@section('content')
<div class="container mt-4">

    {{-- Status članka --}}
    @if($objavljen)
        <span class="badge bg-success">✓ Objavljeno</span>
    @else
        <span class="badge bg-secondary">📝 Skica</span>
    @endif

    <h1 class="mt-2">{{ $naslov }}</h1>
    <p class="text-muted">Autor: {{ $autor }}</p>
    <p>{{ $sadrzaj }}</p>

    {{-- Komentari --}}
    @if($komentara > 0)
        <div class="alert alert-info">
            Ovaj članak ima {{ $komentara }} komentara.
        </div>
    @else
        <div class="alert alert-light">
            Još nema komentara. Budite prvi!
        </div>
    @endif

</div>
@endsection