@extends('layouts.app')

@section('title', 'Could not start payment')

@section('content')
    <h1>Something went wrong</h1>
    <p style="color:#6b7280;">PayWay rejected this request before a QR could be generated. This is usually a
        configuration issue on our side, not something you did — the amount and details you entered are safe.</p>

    @if ($transaction)
        <dl style="margin-top:1.5rem;">
            <dt>Transaction ID</dt><dd>{{ $transaction->tran_id }}</dd>
            <dt>Reason</dt><dd>{{ $result['status']['message'] ?? 'Unknown error' }}</dd>
        </dl>
    @endif

    <a class="button-link" href="{{ route('payway.form') }}">Try again</a>
@endsection