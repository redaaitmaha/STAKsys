<?php

namespace App\Http\Controllers;

use App\Mail\InvoiceCreated;
use App\Models\Client;
use App\Models\Invoice;
use App\Support\InvoiceNumbering;
use App\Support\PaymentTerms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $statuses = ['draft', 'sent', 'partial', 'paid', 'overdue', 'due_soon', 'written_off', 'disputed'];

        $invoices = Invoice::query()
            ->with('client')
            ->withSum('payments', 'amount')
            ->when($request->search, fn ($q, $search) => $q
                ->where('number', 'like', "%{$search}%"))
            ->when($request->status === 'overdue', fn ($q) => $q->overdue())
            ->when($request->status === 'due_soon', fn ($q) => $q->dueSoon())
            ->when($request->status && ! in_array($request->status, ['overdue', 'due_soon']), fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('issue_date')
            ->paginate(15);

        return view('invoices.index', [
            'invoices' => $invoices,
            'statuses' => $statuses,
            'clients' => Client::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('invoices.create', ['clients' => Client::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['number'] = InvoiceNumbering::reserve();
        $data['due_date'] = $this->resolveDueDate($data);

        $invoice = Invoice::create($data);
        $this->syncItems($invoice, $request);
        $justSent = $this->captureSentAt($invoice);
        $invoice->recalculate();

        if ($justSent) {
            $this->emailInvoiceToClient($invoice);
        }

        return redirect()->route('invoices.show', $invoice)
            ->with('toast', ['message' => "Invoice {$invoice->number} created.", 'variant' => 'success']);
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['client', 'payments', 'items']);

        return view('invoices.show', [
            'invoice' => $invoice,
            'clients' => Client::orderBy('name')->get(),
        ]);
    }

    public function edit(Invoice $invoice): View
    {
        $invoice->load(['client', 'items']);

        return view('invoices.edit', [
            'invoice' => $invoice,
            'clients' => Client::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $data = $this->validated($request);
        $data['due_date'] = $this->resolveDueDate($data);

        $invoice->update($data);
        $this->syncItems($invoice, $request);
        $justSent = $this->captureSentAt($invoice);
        $invoice->recalculate();

        if ($justSent) {
            $this->emailInvoiceToClient($invoice);
        }

        return redirect()->route('invoices.show', $invoice)
            ->with('toast', ['message' => "Invoice {$invoice->number} updated.", 'variant' => 'success']);
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('toast', ['message' => "Invoice {$invoice->number} and its payments deleted.", 'variant' => 'success']);
    }

    public function markWrittenOff(Invoice $invoice): RedirectResponse
    {
        $invoice->update(['status' => Invoice::STATUS_WRITTEN_OFF]);

        return redirect()->route('invoices.show', $invoice)
            ->with('toast', ['message' => "Invoice {$invoice->number} marked as written off.", 'variant' => 'success']);
    }

    public function markDisputed(Invoice $invoice): RedirectResponse
    {
        $invoice->update(['status' => Invoice::STATUS_DISPUTED]);

        return redirect()->route('invoices.show', $invoice)
            ->with('toast', ['message' => "Invoice {$invoice->number} marked as disputed.", 'variant' => 'success']);
    }

    public function revertToSent(Invoice $invoice): RedirectResponse
    {
        $invoice->update(['status' => Invoice::STATUS_SENT]);
        $invoice->syncStatus();

        return redirect()->route('invoices.show', $invoice)
            ->with('toast', ['message' => "Invoice {$invoice->number} reverted to sent.", 'variant' => 'success']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'client_id' => ['required', Rule::exists('clients', 'id')->where('user_id', auth()->id())],
            'description' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,sent,paid'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tax_exempt' => ['nullable', 'boolean'],
            'currency' => ['nullable', 'string', 'size:3'],
            'payment_terms' => ['nullable', PaymentTerms::rule()],
            'notes' => ['nullable', 'string'],
        ]);
    }

    /**
     * Replace the invoice's line items with the submitted set.
     * `items` is an array of ['description', 'quantity', 'unit_price'] rows.
     * Falls back to a single line from the legacy amount when no items
     * are submitted.
     */
    private function syncItems(Invoice $invoice, Request $request): void
    {
        $rows = collect($request->input('items', []))
            ->filter(fn ($row) => trim((string) ($row['description'] ?? '')) !== '')
            ->values();

        if ($rows->isEmpty()) {
            $rows = collect([[
                'description' => $request->input('description') ?: "Invoice {$invoice->number}",
                'quantity' => 1,
                'unit_price' => (float) $invoice->amount,
            ]]);
        }

        $invoice->items()->delete();

        $rows->each(function ($row, $index) use ($invoice) {
            $invoice->items()->create([
                'description' => trim($row['description']),
                'quantity' => max(0.01, (float) ($row['quantity'] ?? 1)),
                'unit_price' => max(0, (float) ($row['unit_price'] ?? 0)),
                'sort_order' => $index,
            ]);
        });
    }

    /**
     * Record when an invoice first leaves draft status.
     *
     * @return bool true when this call is what sent the invoice, so the
     *              client is emailed exactly once.
     */
    private function captureSentAt(Invoice $invoice): bool
    {
        if ($invoice->status === Invoice::STATUS_DRAFT || $invoice->sent_at !== null) {
            return false;
        }

        $invoice->update(['sent_at' => now()]);

        return true;
    }

    /**
     * Let the client know their invoice is ready, with a link to pay it in
     * the portal. Clients without an email on file are skipped silently.
     */
    private function emailInvoiceToClient(Invoice $invoice): void
    {
        $email = $invoice->client?->email;

        if (blank($email)) {
            return;
        }

        Mail::to($email)->send(new InvoiceCreated($invoice));
    }

    /**
     * Derive the due date from the chosen payment terms when the user
     * has not set an explicit due date.
     */
    private function resolveDueDate(array $data): ?string
    {
        if (! empty($data['due_date'])) {
            return $data['due_date'];
        }

        return PaymentTerms::dueDate($data['payment_terms'] ?? null, $data['issue_date']);
    }
}
