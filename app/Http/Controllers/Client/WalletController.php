<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // get or create wallet for the authenticated user
        $wallet = Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0]
        );

        $transactions = WalletTransaction::where('wallet_id', $wallet->id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return view('client.wallet.index', compact('wallet', 'transactions'));
    }

    public function topUp(Request $request)
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'idempotency_key' => ['nullable', 'string', 'max:255'],
        ]);

        $user = auth()->user();

        $idempotencyKey = $request->input('idempotency_key');

        DB::transaction(function () use ($user, $request, $idempotencyKey) {
            $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0]);

            // If idempotency key provided and transaction exists, do nothing
            if ($idempotencyKey) {
                $existing = WalletTransaction::where('wallet_id', $wallet->id)
                    ->where('idempotency_key', $idempotencyKey)
                    ->first();
                if ($existing) {
                    return;
                }
            }

            $amount = round($request->input('amount'), 2);

            $wallet->balance = $wallet->balance + $amount;
            $wallet->save();

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'topup',
                'amount' => $amount,
                'meta' => $request->input('meta', null),
                'idempotency_key' => $idempotencyKey,
            ]);
        });

        return redirect()->route('client.wallet.index')->with('success', 'Portefeuille approvisionné avec succès.');
    }

    public function pay(Request $request)
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $user = auth()->user();

        $amount = round($request->input('amount'), 2);

        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0]);

        if ($wallet->balance < $amount) {
            return redirect()->route('client.wallet.index')->with('error', "Solde insuffisant pour effectuer le paiement.");
        }

        DB::transaction(function () use ($wallet, $amount, $request) {
            $wallet->balance = $wallet->balance - $amount;
            $wallet->save();

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'payment',
                'amount' => $amount,
                'meta' => $request->input('meta', null),
            ]);
        });

        return redirect()->route('client.wallet.index')->with('success', 'Paiement effectué avec succès.');
    }

    // API endpoint to return current user's wallet balance
    public function balance(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0]);

        return response()->json(['balance' => (float) $wallet->balance]);
    }
}
