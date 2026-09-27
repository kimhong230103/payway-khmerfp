@extends('layouts.app')

@section('title', 'Transaction not found')

@section('content')
    <h1>We couldn't find that transaction</h1>
    <p style="color:#6b7280;">
        No matching transaction ID was supplied. If you completed a payment and see this,
        please contact support with the time of your transfer.
    </p>
    <a class="button-link" href="{{ route('payway.form') }}">Back to the form</a>
@endsection
