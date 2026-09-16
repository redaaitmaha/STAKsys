<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::query()
            ->with('invoice.client')
            ->when($request->invoice_id, fn ($q, $invoiceId) => $q->where('invoice_id', $invoiceId))
            ->orderByDesc('paid_on')
            ->paginate(15);

        return view('payments.index', [
            'payments' => $payments,
            'invoices' => Invoice::with('client')->orderByDesc('issue_date')->get(),
        ]);
    }

    public function create(): View
    {
        return view('payments.create', ['invoices' => Invoice::with('client')->orderByDesc('issue_date')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'invoice_id' => ['required', Rule::exists('invoices', 'id')->where('user_id', auth()->id())],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'paid_on' => ['required', 'date'],
            'method' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $payment = Payment::create($data);

        $invoice = $payment->invoice;
        $invoice->syncStatus();

        return redirect()->route('payments.show', $payment)
            ->with('toast', ['message' => $this->statusMessage('recorded', $invoice), 'variant' => 'success']);
    }

    public function show(Payment $payment): View
    {
        $payment->load('invoice.client');

        return view('payments.show', [
            'payment' => $payment,
            'invoices' => Invoice::with('client')->orderByDesc('issue_date')->get(),
        ]);
    }

    public function edit(Payment $payment): View
    {
        return view('payments.edit', [
            'payment' => $payment,
            'invoices' => Invoice::with('client')->orderByDesc('issue_date')->get(),
        ]);
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $data = $request->validate([
            'invoice_id' => ['required', Rule::exists('invoices', 'id')->where('user_id', auth()->id())],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'paid_on' => ['required', 'date'],
            'method' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $payment->update($data);

        $invoice = $payment->invoice;
        $invoice->syncStatus();

        return redirect()->route('payments.show', $payment)
            ->with('toast', ['message' => $this->statusMessage('updated', $invoice), 'variant' => 'success']);
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $invoice = $payment->invoice;
        $invoiceId = $invoice->id;
        $payment->delete();
        $invoice->syncStatus();

        $balance = $invoice->balance();

        return redirect()->route('payments.index')
            ->with('toast', [
                'message' => "Payment deleted — {$invoice->number} balance recalculated to {$balance}.",
                'variant' => 'success',
                'duration' => 5000,
                'action' => [
                    'label' => 'Undo',
                    'url' => route('payments.restore', $payment),
                ],
            ]);
    }

    public function restore(Payment $payment): RedirectResponse
    {
        $invoice = $payment->invoice;
        $payment->restore();
        $invoice->syncStatus();

        return redirect()->route('payments.index')
            ->with('toast', [
                'message' => "Payment restored — {$invoice->number} balance recalculated to {$invoice->balance()}.",
                'variant' => 'success',
            ]);
    }

    private function statusMessage(string $verb, Invoice $invoice): string
    {
        return match ($invoice->displayStatus()) {
            Invoice::STATUS_PAID => "Payment {$verb} — {$invoice->number} is now Paid.",
            Invoice::STATUS_PARTIAL => "Payment {$verb} — {$invoice->number} is now partially paid (balance {$invoice->balance()}).",
            default => "Payment {$verb} — {$invoice->number} balance is {$invoice->balance()}.",
        };
    }
}
