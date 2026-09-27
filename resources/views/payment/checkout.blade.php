@extends('layouts.app')

@section('title', 'Scan to pay — KhmerFP')

@section('content')
    <h1>Scan with ABA Mobile to pay</h1>
    <p style="color:#6b7280;">Transaction <strong>{{ $transaction->tran_id }}</strong> —
        {{ number_format($transaction->amount) }} {{ $transaction->currency }}</p>

    @if ($qrImage)
        <img src="{{ $qrImage }}" alt="ABA PayWay QR code" style="display:block;margin:1rem auto;max-width:260px;">
    @endif

    @if ($deeplink)
        <a class="button-link" href="{{ $deeplink }}" style="display:block;text-align:center;background:#2563eb;color:#fff;padding:.75rem;border-radius:8px;text-decoration:none;font-weight:600;">
            Open ABA Mobile app
        </a>
    @endif

    <p id="waitingText" style="text-align:center;color:#6b7280;margin-top:1.5rem;">
        Waiting for payment confirmation…
    </p>

    <script>
        const successUrl = @json(route('payway.success', ['tran_id' => $transaction->tran_id]));
        const cancelUrl = @json(route('payway.cancel', ['tran_id' => $transaction->tran_id]));
        const statusUrl = @json(route('payway.status', $transaction->tran_id));

        const poll = setInterval(async () => {
            try {
                const res = await fetch(statusUrl);
                const body = await res.json();

                if (body.status === 'success') {
                    clearInterval(poll);
                    window.location.href = successUrl;
                } else if (body.status === 'failed' || body.status === 'cancelled') {
                    clearInterval(poll);
                    window.location.href = cancelUrl;
                }
            } catch (e) {}
        }, 3000);
    </script>
@endsection