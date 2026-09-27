<?php

namespace Tests\Feature;

use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CallbackTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'payway.merchant_id' => 'test_merchant',
            'payway.api_key' => 'test_secret_key',
        ]);
    }

    /**
     * The callback body itself is never trusted (PayWay documents no
     * signature on it). Every test here fakes PayWay's *Check Transaction*
     * response instead, since that's the call that actually decides the
     * outcome.
     */
    protected function fakeCheckTransaction(int $statusCode): void
    {
        Http::fake([
            '*/check-transaction-2' => Http::response([
                'data' => ['payment_status_code' => $statusCode],
                'status' => ['code' => '00', 'message' => 'Success!'],
            ]),
        ]);
    }

    public function test_callback_triggers_verification_and_marks_successful(): void
    {
        $transaction = Transaction::create([
            'tran_id' => 'FP1', 'name' => 'Test', 'account_number' => '000111',
            'amount' => 1, 'currency' => 'KHR', 'status' => 'pending',
        ]);

        $this->fakeCheckTransaction(0); // 0 = APPROVED

        $this->postJson('/pay/callback', [
            'tran_id' => 'FP1', 'status' => '0', 'apv' => '123456',
        ])->assertOk();

        $this->assertSame('success', $transaction->fresh()->status);
    }

    public function test_callback_body_status_is_not_trusted_on_its_own(): void
    {
        $transaction = Transaction::create([
            'tran_id' => 'FP2', 'name' => 'Test', 'account_number' => '000111',
            'amount' => 1, 'currency' => 'KHR', 'status' => 'pending',
        ]);

        // Attacker (or a buggy client) posts status "0" in the body, but
        // PayWay's own Check Transaction API says it was actually declined.
        $this->fakeCheckTransaction(3); // 3 = DECLINED

        $this->postJson('/pay/callback', [
            'tran_id' => 'FP2', 'status' => '0', 'apv' => '999',
        ])->assertOk();

        $this->assertSame('failed', $transaction->fresh()->status);
    }

    public function test_duplicate_callback_does_not_double_apply(): void
    {
        $transaction = Transaction::create([
            'tran_id' => 'FP3', 'name' => 'Test', 'account_number' => '000111',
            'amount' => 1, 'currency' => 'KHR', 'status' => 'pending',
        ]);

        $this->fakeCheckTransaction(0);

        $this->postJson('/pay/callback', ['tran_id' => 'FP3', 'status' => '0', 'apv' => '999'])
            ->assertOk();
        $firstReceivedAt = $transaction->fresh()->callback_received_at;

        // PayWay redelivers the same result a second time.
        $this->postJson('/pay/callback', ['tran_id' => 'FP3', 'status' => '0', 'apv' => '999'])
            ->assertOk()
            ->assertJson(['message' => 'already processed']);

        // Only one Check Transaction call should have gone out.
        Http::assertSentCount(1);
        $this->assertEquals($firstReceivedAt, $transaction->fresh()->callback_received_at);
    }

    public function test_callback_for_unknown_tran_id_returns_404(): void
    {
        $this->postJson('/pay/callback', ['tran_id' => 'DOES-NOT-EXIST', 'status' => '0'])
            ->assertStatus(404);
    }

    public function test_callback_missing_tran_id_returns_400(): void
    {
        $this->postJson('/pay/callback', ['status' => '0'])
            ->assertStatus(400);
    }
}
