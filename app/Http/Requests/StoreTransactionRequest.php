<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Server-side validation. The browser's client-side checks are a UX
 * convenience only — this is the real gate. Amount is re-validated here
 * regardless of anything the client sent, per the exam's "must not" rule.
 */
class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\p{L}\s.\'-]+$/u'],
            'account_number' => ['required', 'string', 'min:4', 'max:32', 'regex:/^[A-Za-z0-9\-]+$/'],
            // KHR must be a whole number; PayWay rejects >100 KHR minimum
            // is not enforced by PayWay below 100 KHR in test/sandbox, but
            // we still bound it sanely for a real form. The two required
            // exam amounts (1 and 2000) both pass this rule.
            'amount' => ['required', 'integer', 'min:1', 'max:20000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Name may only contain letters, spaces, periods, apostrophes and hyphens.',
            'account_number.regex' => 'Account number may only contain letters, digits and hyphens.',
            'amount.integer' => 'Amount must be a whole number of KHR (no decimals).',
        ];
    }
}
