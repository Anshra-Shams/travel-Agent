<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    /**
     * Display the payment methods list.
     */
    public function index(): View
    {
        $methods = PaymentMethod::query()
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        return view('payments.index', [
            'methods' => $methods,
            'types' => PaymentMethod::TYPES,
        ]);
    }

    /**
     * Store a new payment method.
     */
    public function store(Request $request): RedirectResponse
    {
        PaymentMethod::create($this->validatedData($request));

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment method added successfully.');
    }

    /**
     * Update an existing payment method.
     */
    public function update(Request $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $paymentMethod->update($this->validatedData($request));

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment method updated successfully.');
    }

    /**
     * Toggle active/inactive status for a payment method.
     */
    public function toggleStatus(PaymentMethod $paymentMethod): RedirectResponse
    {
        $paymentMethod->update([
            'status' => $paymentMethod->status === 'active' ? 'inactive' : 'active',
        ]);

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment method status updated.');
    }

    /**
     * Delete a payment method.
     */
    public function destroy(PaymentMethod $paymentMethod): RedirectResponse
    {
        $paymentMethod->delete();

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment method deleted.');
    }

    /**
     * Validate request input for creating or updating a payment method.
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(array_keys(PaymentMethod::TYPES))],
            'account_title' => ['nullable', 'string', 'max:150'],
            'account_number' => ['nullable', 'string', 'max:100'],
            'iban' => ['nullable', 'string', 'max:100'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'branch_code' => ['nullable', 'string', 'max:50'],
            'instructions' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}
