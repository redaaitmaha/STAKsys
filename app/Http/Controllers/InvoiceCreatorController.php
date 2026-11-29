<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Support\InvoiceNumbering;
use App\Support\PaymentTerms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvoiceCreatorController extends Controller
{
    public function index(Request $request): View
    {
        $clients = Client::orderBy('name')->get();

        // "+ New invoice" links pass the client's route key (?client=slug);
        // the wizard opens with that client already selected.
        $preselectedClient = $clients->firstWhere('slug', $request->query('client'));

        return view('invoices.creator', [
            'clients' => $clients,
            'preselectedClientId' => $preselectedClient?->id,
            'nextNumber' => InvoiceNumbering::peek(),
            'terms' => PaymentTerms::options(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'client_id' => ['nullable', Rule::exists('clients', 'id')->where('user_id', auth()->id())],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tax_exempt' => ['nullable', 'boolean'],
            'currency' => ['nullable', 'string', 'size:3'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'payment_details' => ['nullable', 'string', 'max:1000'],
            'payment_terms' => ['nullable', PaymentTerms::rule()],
            'due_date' => ['nullable', 'date'],
            'issue_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];

        // inline-new-client rules apply only when no existing client is chosen
        // (the hidden fields still submit empty strings in the browser)
        if (! $request->filled('client_id')) {
            $rules['new_client.name'] = ['required', 'string', 'max:255'];
            $rules['new_client.email'] = ['nullable', 'email', 'max:255'];
            $rules['new_client.phone'] = ['nullable', 'string', 'max:50'];
            $rules['new_client.company'] = ['nullable', 'string', 'max:255'];
            $rules['new_client.address'] = ['nullable', 'string', 'max:255'];
            $rules['new_client.city'] = ['nullable', 'string', 'max:100'];
            $rules['new_client.state'] = ['nullable', 'string', 'max:100'];
            $rules['new_client.zip'] = ['nullable', 'string', 'max:20'];
            $rules['new_client.tax_id'] = ['nullable', 'string', 'max:100'];
        }

        $data = $request->validate($rules);

        // resolve client: existing (update billing from the form) or create inline
        if (! empty($data['client_id'])) {
            $client = Client::findOrFail($data['client_id']);
            $client->update(array_filter([
                'company' => $request->input('new_client.company'),
                'address' => $request->input('new_client.address'),
                'city' => $request->input('new_client.city'),
                'state' => $request->input('new_client.state'),
                'zip' => $request->input('new_client.zip'),
                'tax_id' => $request->input('new_client.tax_id'),
            ], fn ($value) => $value !== null));
        } else {
            $client = Client::create([
                'name' => $data['new_client']['name'],
                'email' => $data['new_client']['email'] ?? null,
                'phone' => $data['new_client']['phone'] ?? null,
                'company' => $data['new_client']['company'] ?? null,
                'address' => $data['new_client']['address'] ?? null,
                'city' => $data['new_client']['city'] ?? null,
                'state' => $data['new_client']['state'] ?? null,
                'zip' => $data['new_client']['zip'] ?? null,
                'tax_id' => $data['new_client']['tax_id'] ?? null,
            ]);
        }

        $invoice = Invoice::create([
            'client_id' => $client->id,
            'number' => InvoiceNumbering::reserve(),
            'status' => Invoice::STATUS_DRAFT,
            'issue_date' => $data['issue_date'],
            'due_date' => $data['due_date'] ?? PaymentTerms::dueDate($data['payment_terms'] ?? null, $data['issue_date']),
            'amount' => 0, // recalculated below
            'discount' => (float) ($data['discount'] ?? 0),
            'tax_rate' => (float) ($data['tax_rate'] ?? 0),
            'tax_exempt' => (bool) ($data['tax_exempt'] ?? false),
            'currency' => $data['currency'] ?? auth()->user()->currencyCode(),
            'payment_method' => $data['payment_method'] ?? null,
            'payment_details' => $data['payment_details'] ?? null,
            'payment_terms' => $data['payment_terms'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($data['items'] as $index => $row) {
            $invoice->items()->create([
                'description' => $row['description'],
                'quantity' => (float) $row['quantity'],
                'unit_price' => (float) $row['unit_price'],
                'sort_order' => $index,
            ]);
        }

        $invoice->recalculate();
        $invoice->refresh();

        return redirect()->route('invoices.show', $invoice)
            ->with('toast', ['message' => "Invoice {$invoice->number} created.", 'variant' => 'success']);
    }
}
