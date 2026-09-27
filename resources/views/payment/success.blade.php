@extends('layouts.app')

@section('title', 'Transfer status')

@section('content')
    <h1>Transfer status</h1>

    <span class="status {{ $transaction->status }}">{{ strtoupper($transaction->status) }}</span>

    <dl style="margin-top:1.5rem;">
        <dt>Transaction ID</dt><dd>{{ $transaction->tran_id }}</dd>
        <dt>Name</dt><dd>{{ $transaction->name }}</dd>
        <dt>Account</dt><dd>{{ $transaction->account_number }}</dd>
        <dt>Amount</dt><dd>{{ number_format($transaction->amount) }} {{ $transaction->currency }}</dd>
        @if($transaction->apv)
            <dt>Approval code</dt><dd>{{ $transaction->apv }}</dd>
        @endif
        @if($transaction->bank_ref)
            <dt>Bank reference</dt><dd>{{ $transaction->bank_ref }}</dd>
        @endif
    </dl>

    @if($transaction->status === 'pending')
        <p style="margin-top:1.5rem;color:#854d0e;">
            We're still waiting for final confirmation from PayWay. Refresh this page in a moment —
            the result is confirmed by PayWay's server-to-server callback, not by this redirect alone.
        </p>
    @elseif($transaction->status === 'success')
        <p style="margin-top:1.5rem;color:#166534;">Your transfer was completed successfully.</p>
    @else
        <p style="margin-top:1.5rem;color:#991b1b;">
            {{ $transaction->failure_reason ?? 'This transfer did not complete.' }}
        </p>
    @endif

    <a class="button-link" href="{{ route('payway.form') }}">Send another transfer</a>
@endsection
