<?php

namespace Tests\Unit;

use App\Services\PayWayService;
use Tests\TestCase;

class PayWayServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'payway.merchant_id' => 'test_merchant',
            'payway.api_key' => 'test_secret_key',
            'payway.env' => 'sandbox',
            'payway.currency' => 'KHR',
            'payway.lifetime_minutes' => 30,
        ]);
    }

    public function test_purchase_payload_hash_matches_manual_computation(): void
    {
        $service = app(PayWayService::class);

        $payload = $service->buildPurchasePayload([
            'tran_id' => 'FP20260921000001TEST',
            'amount' => 1,
            'name' => 'Sokha Chan',
            'account_number' => '000123456',
        ]);

        // Rebuild the exact same concatenation independently and confirm
        // the service's hash matches — this is the check I'd walk through
        // in the follow-up interview.
        $expectedString =
            $payload['req_time'].
            $payload['merchant_id'].
            $payload['tran_id'].
            $payload['amount'].
            $payload['items'].
            $payload['shipping'].
            $payload['firstname'].
            $payload['lastname'].
            $payload['email'].
            $payload['phone'].
            $payload['type'].
            $payload['payment_option'].
            $payload['return_url'].
            $payload['cancel_url'].
            $payload['continue_success_url'].
            $payload['return_deeplink'].
            $payload['currency'].
            $payload['custom_fields'].
            $payload['return_params'].
            $payload['payout'].
            $payload['lifetime'].
            $payload['additional_params'].
            $payload['google_pay_token'].
            $payload['skip_success_page'];

        $expectedHash = base64_encode(hash_hmac('sha512', $expectedString, 'test_secret_key', true));

        $this->assertSame($expectedHash, $payload['hash']);
    }

    public function test_purchase_payload_never_exposes_the_api_key(): void
    {
        $service = app(PayWayService::class);

        $payload = $service->buildPurchasePayload([
            'tran_id' => 'FP20260921000002TEST',
            'amount' => 2000,
            'name' => 'Dara Pich',
            'account_number' => '000987654',
        ]);

        $this->assertStringNotContainsString('test_secret_key', json_encode($payload));
    }

    public function test_check_transaction_hash_matches_manual_computation(): void
    {
        \Illuminate\Support\Facades\Http::fake([
            '*/check-transaction-2' => \Illuminate\Support\Facades\Http::response([
                'data' => ['payment_status_code' => 0],
            ]),
        ]);

        $service = app(PayWayService::class);
        $service->checkTransaction('FP20260921000001TEST');

        \Illuminate\Support\Facades\Http::assertSent(function ($request) {
            $body = $request->data();
            $expected = base64_encode(hash_hmac(
                'sha512',
                $body['req_time'].$body['merchant_id'].$body['tran_id'],
                'test_secret_key',
                true
            ));

            return $body['hash'] === $expected;
        });
    }
}
