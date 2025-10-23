@extends('client.layouts.app')

@section('content')
<div class="container">
    <h2>Portefeuille</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <h4>Solde: {{ number_format($wallet->balance, 2) }} </h4>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Approvisionner</h5>
                    <form action="{{ route('client.wallet.topup') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Montant</label>
                            <input type="number" step="0.01" name="amount" class="form-control" required>
                        </div>
                        <button class="btn btn-primary">Approvisionner</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Payer</h5>
                    <form action="{{ route('client.wallet.pay') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Montant</label>
                            <input type="number" step="0.01" name="amount" class="form-control" required>
                        </div>
                        <button class="btn btn-success">Payer (virtuel)</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <h5>Dernières transactions</h5>
    <table class="table">
        <thead>
            <tr>
                <th>Type</th>
                <th>Montant</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $tx)
                <tr>
                    <td>{{ ucfirst($tx->type) }}</td>
                    <td>{{ number_format($tx->amount, 2) }}</td>
                    <td>{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
