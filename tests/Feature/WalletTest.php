<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Wallet;

class WalletTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // run the migrations
        $this->artisan('migrate');
    }

    public function test_top_up_increases_balance()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('client.wallet.topup'), ['amount' => 50])
            ->assertRedirect(route('client.wallet.index'));

        $this->assertDatabaseHas('wallets', ['user_id' => $user->id, 'balance' => 50.00]);
    }

    public function test_payment_decreases_balance()
    {
        $user = User::factory()->create();
        Wallet::create(['user_id' => $user->id, 'balance' => 100]);

        $this->actingAs($user)
            ->post(route('client.wallet.pay'), ['amount' => 30])
            ->assertRedirect(route('client.wallet.index'));

        $this->assertDatabaseHas('wallets', ['user_id' => $user->id, 'balance' => 70.00]);
    }

    public function test_payment_fails_when_insufficient_balance()
    {
        $user = User::factory()->create();
        Wallet::create(['user_id' => $user->id, 'balance' => 10]);

        $this->actingAs($user)
            ->post(route('client.wallet.pay'), ['amount' => 50])
            ->assertRedirect(route('client.wallet.index'));

        // balance should remain unchanged
        $this->assertDatabaseHas('wallets', ['user_id' => $user->id, 'balance' => 10.00]);
    }

    public function test_top_up_idempotency()
    {
        $user = User::factory()->create();
        $key = 'unique-key-123';

        $this->actingAs($user)
            ->post(route('client.wallet.topup'), ['amount' => 25, 'idempotency_key' => $key]);

        // second request with same key should not double-charge
        $this->actingAs($user)
            ->post(route('client.wallet.topup'), ['amount' => 25, 'idempotency_key' => $key]);

        $this->assertDatabaseHas('wallets', ['user_id' => $user->id, 'balance' => 25.00]);
    }
}
