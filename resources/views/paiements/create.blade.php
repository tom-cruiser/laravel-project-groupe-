@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Créer Paiement (placeholder)</h1>
    <form action="{{ route('paiements.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Montant</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>
        <button class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
