@extends('layouts.app')

@section('content')
<div class="dala-container py-5 text-center">
    <h2 class="mb-4" style="font-family: 'Playfair Display', serif; color: #B95EA1;">
        Comanda ta a fost plasată cu succes!
    </h2>
    <p style="font-family: 'Playfair Display', serif; font-size: 1.1rem;">
        Îți mulțumim pentru achiziție.
    </p>
    <a href="{{ route('welcome') }}" class="btn btn-purple mt-4">
        Înapoi la homepage
    </a>
</div>
@endsection
