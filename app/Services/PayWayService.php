<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Thin wrapper around ABA PayWay's Purchase / Check-Transaction APIs.
 *
 * Every hash formula below is copied field-for-field from the official spec
 * at developer.payway.com.kh (Purchase and Check Transaction) — not from a
 * blog post or a community SDK. Order matters: PayWay hashes a plain
 * concatenation of values, not a JSON object, so getting the field order
 * wrong produces a hash that silently fails PayWay's own check.
 *
 * The return_url / callback_url notification itself carries no documented
 * signature (just plain JSON: tran_id, apv, status, return_params), so it
 * is never trusted on its own — see PaymentController::verifyAndRecord(),
 * which re-derives the real result via checkTransaction() below.
 */
class PayWayService
{
    protected string $merchantId;
    protected string $apiKey;
    protected string $baseUrl;
    protected int $lifetimeMinutes;
    protected string $currency;

    public function __construct()
    {
        $this->merchantId = (string) config('payway.merchant_id');
        $this->apiKey = (string) config('payway.api_key');
        $this->baseUrl = (string) config('payway.base_url');
        $this->lifetimeMinutes = (int) config('payway.lifetime_minutes');
        $this->currency = (string) config('payway.currency');

        if ($this->merchantId === '' || $this->apiKey === '') {
            throw new RuntimeException(
                'PAYWAY_MERCHANT_ID / PAYWAY_API_KEY are not configured.'
            );
        }
    }

    public function checkoutUrl(): string
    {
        return "{$this->baseUrl}/api/payment-gateway/v1/payments/purchase";
    }

    /**
     * Build the full, signed field set for a Purchase request.
     *
     * @param  array{tran_id:string, amount:int, name:string, account_number:string}  $input
     * @return array<string,string|int>
     */
    public function buildPurchasePayload(array $input): array
    {
        $reqTime = now('UTC')->format('YmdHis');

        $tranId = $input['tran_id'];
        $amount = (string) $input['amount']; // KHR: whole number, no decimals
        $firstname = $input['name'];
        $lastname = '';
        $email = '';
        $phone = '';
        $type = 'purchase';
        $paymentOption = 'abapay_khqr'; // let PayWay decide / customer pick
        $shipping = '0';

        $items = base64_encode(json_encode([[
            'name' => 'Fund transfer',
            'quantity' => 1,
            'price' => (float) $input['amount'],
        ]]));

        $returnUrl = base64_encode(route('payway.callback'));
        $cancelUrl = route('payway.cancel');
        $continueSuccessUrl = route('payway.success');
        $returnDeeplink = '';

        // Account number has no home in PayWay's schema, so we surface a
        // redacted copy in custom_fields purely for portal visibility.
        // The authoritative copy lives in our own `transactions` table,
        // keyed by tran_id — see README "Design decisions".
        $customFields = base64_encode(json_encode([
            'account_number_last4' => substr($input['account_number'], -4),
            'source' => 'khmerfp-payway-form',
        ]));

        $returnParams = json_encode(['tran_id' => $tranId]);
        $payout = '';
        $lifetime = $this->lifetimeMinutes;
        $additionalParams = '';
        $googlePayToken = '';
        $skipSuccessPage = 0;

        // Exact concatenation order per developer.payway.com.kh/purchase-14530820e0
        $b4hash =
            $reqTime.
            $this->merchantId.
            $tranId.
            $amount.
            $items.
            $shipping.
            $firstname.
            $lastname.
            $email.
            $phone.
            $type.
            $paymentOption.
            $returnUrl.
            $cancelUrl.
            $continueSuccessUrl.
            $returnDeeplink.
            $this->currency.
            $customFields.
            $returnParams.
            $payout.
            $lifetime.
            $additionalParams.
            $googlePayToken.
            $skipSuccessPage;

        $hash = $this->sign($b4hash);

        return [
            'req_time' => $reqTime,
            'merchant_id' => $this->merchantId,
            'tran_id' => $tranId,
            'amount' => $amount,
            'items' => $items,
            'shipping' => $shipping,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'phone' => $phone,
            'type' => $type,
            'payment_option' => $paymentOption,
            'return_url' => $returnUrl,
            'cancel_url' => $cancelUrl,
            'continue_success_url' => $continueSuccessUrl,
            'return_deeplink' => $returnDeeplink,
            'currency' => $this->currency,
            'custom_fields' => $customFields,
            'return_params' => $returnParams,
            'payout' => $payout,
            'lifetime' => $lifetime,
            'additional_params' => $additionalParams,
            'google_pay_token' => $googlePayToken,
            'skip_success_page' => $skipSuccessPage,
            'view_type' => 'hosted_view',
            'hash' => $hash,
        ];
    }

    /**
     * Server-to-server Purchase call. PayWay answers with JSON (KHQR string,
     * QR image, ABA PAY deeplink) which the controller renders on our own
     * page. Never throws on a PayWay rejection (e.g. KHR amount <= 100):
     * the caller inspects ['status']['code'] and shows a friendly error.
     */
    public function purchase(array $input): array
    {
        $payload = $this->buildPurchasePayload($input);

        try {
            $response = $this->http()->post($this->checkoutUrl(), $payload);
        } catch (ConnectionException $e) {
            Log::error('payway.purchase.connection_error', [
                'tran_id' => $input['tran_id'],
                'error' => $e->getMessage(),
            ]);

            return ['status' => ['code' => 'connection_error', 'message' => 'Could not reach PayWay. Please try again.']];
        }

        if ($response->failed()) {
            Log::warning('payway.purchase.http_error', [
                'tran_id' => $input['tran_id'],
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);
        }

        return $response->json() ?? [
            'status' => ['code' => 'invalid_response', 'message' => 'PayWay returned an unexpected response.'],
        ];
    }

    /**
     * Server-to-server verification call. Used by the callback and the
     * success page — we never trust a redirect or a webhook body alone.
     * Returns [] if PayWay can't be reached, leaving the transaction pending.
     */
    public function checkTransaction(string $tranId): array
    {
        $reqTime = now('UTC')->format('YmdHis');
        $hash = $this->sign($reqTime.$this->merchantId.$tranId);

        try {
            $response = $this->http()->post(
                "{$this->baseUrl}/api/payment-gateway/v1/payments/check-transaction-2",
                [
                    'req_time' => $reqTime,
                    'merchant_id' => $this->merchantId,
                    'tran_id' => $tranId,
                    'hash' => $hash,
                ]
            );
        } catch (ConnectionException $e) {
            Log::error('payway.check_transaction.connection_error', [
                'tran_id' => $tranId,
                'error' => $e->getMessage(),
            ]);

            return [];
        }

        if ($response->failed()) {
            Log::warning('payway.check_transaction.http_error', [
                'tran_id' => $tranId,
                'status' => $response->status(),
            ]);
        }

        return $response->json() ?? [];
    }

    /**
     * Shared HTTP client: JSON, 10s timeout, retries only on network
     * failures (not on 4xx rejections), and an optional local CA bundle
     * for Windows/WAMP (PAYWAY_CA_BUNDLE, unset on Render/Linux).
     */
    protected function http(): PendingRequest
    {
        return Http::asJson()
            ->timeout(10)
            ->retry(2, 300, fn ($exception) => $exception instanceof ConnectionException, throw: false)
            ->when(
                config('payway.ca_bundle'),
                fn ($http, $bundle) => $http->withOptions(['verify' => $bundle])
            );
    }

    protected function sign(string $data): string
    {
        return base64_encode(hash_hmac('sha512', $data, $this->apiKey, true));
    }
}
