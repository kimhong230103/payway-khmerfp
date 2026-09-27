@extends('layouts.app')

@section('title', 'Transfer cancelled')

@section('content')
    <h1>Transfer cancelled</h1>
    <p style="color:#6b7280;">The payment was cancelled or closed before it completed. No funds were moved.</p>

    @if($transaction)
        <dl style="margin-top:1.5rem;">
            <dt>Transaction ID</dt><dd>{{ $transaction->tran_id }}</dd>
        </dl>
    @endif

    <a class="button-link" href="{{ route('payway.form') }}">Try again</a>
@endsection
