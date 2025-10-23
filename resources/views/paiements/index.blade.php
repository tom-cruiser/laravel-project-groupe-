@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Paiements</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <p>Liste des paiements (placeholder).</p>
    <a href="{{ route('paiements.create') }}" class="btn btn-primary">Nouveau paiement</a>
</div>
@endsection
