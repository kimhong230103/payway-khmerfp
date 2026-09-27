@extends('layouts.app')

@section('title', 'Send a transfer')

@section('content')
    <h1>Send a transfer</h1>
    <p style="color:#6b7280;font-size:.9rem;">Amounts are in KHR. You'll be taken to ABA PayWay to complete payment.</p>

    <form method="POST" action="{{ route('payway.initiate') }}" novalidate>
        @csrf

        <label for="name">Full name</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="100" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label for="account_number">Destination account number</label>
        <input id="account_number" name="account_number" type="text" value="{{ old('account_number') }}" maxlength="32" required>
        @error('account_number') <div class="error">{{ $message }}</div> @enderror

        <label for="amount">Amount (KHR)</label>
        <input id="amount" name="amount" type="number" min="1" step="1" value="{{ old('amount') }}" required>
        @error('amount') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Continue to PayWay</button>
    </form>

    <p style="color:#9ca3af;font-size:.75rem;margin-top:1.5rem;">
        Client-side checks above are a convenience only — every field is re-validated on the server
        before anything is signed and sent to PayWay.
    </p>
@endsection
