@extends('layouts.app')

@section('title', 'Redirecting to PayWay…')

@section('content')
    <h1>Redirecting to ABA PayWay…</h1>
    <p style="color:#6b7280;">Please wait, you're being taken to the secure checkout page.</p>

    {{-- Auto-submitting hosted-view form. All values, including the hash,
         were computed server-side in PayWayService — nothing here was
         signed in the browser. --}}
    <form id="paywayForm" method="POST" action="{{ $action }}">
        @foreach ($fields as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
    </form>

    <script>
        document.getElementById('paywayForm').submit();
    </script>
@endsection
