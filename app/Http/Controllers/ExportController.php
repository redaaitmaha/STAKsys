<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response as ResponseFacade;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function clients(): StreamedResponse
    {
        $rows = Client::withCount(['projects', 'invoices'])->orderBy('name')->get();

        return $this->csv('clients', [
            'Name', 'Email', 'Phone', 'Company', 'Notes', 'Projects', 'Invoices', 'Created',
        ], $rows, fn (Client $c) => [
            $c->name, $c->email, $c->phone, $c->company, $c->notes,
            $c->projects_count, $c->invoices_count, $c->created_at->format('Y-m-d'),
        ]);
    }

    public function projects(): StreamedResponse
    {
        $rows = Project::with('client')->orderBy('name')->get();

        return $this->csv('projects', [
            'Name', 'Client', 'Status', 'Budget', 'Starts', 'Ends', 'Description', 'Created',
        ], $rows, fn (Project $p) => [
            $p->name, $p->client->name, $p->status, $p->budget,
            $p->starts_on?->format('Y-m-d'), $p->ends_on?->format('Y-m-d'),
            $p->description, $p->created_at->format('Y-m-d'),
        ]);
    }

    public function tasks(): StreamedResponse
    {
        $rows = Task::with('project')->orderBy('due_on')->get();

        $statuses = ['open' => 'Open', 'in_progress' => 'In Progress', 'done' => 'Done'];

        return $this->csv('tasks', [
            'Title', 'Project', 'Status', 'Priority', 'Due', 'Description', 'Created',
        ], $rows, fn (Task $t) => [
            $t->title, $t->project->name, $statuses[$t->status] ?? $t->status,
            ucfirst($t->priority), $t->due_on?->format('Y-m-d'),
            $t->description, $t->created_at->format('Y-m-d'),
        ]);
    }

    public function invoices(): StreamedResponse
    {
        $rows = Invoice::with(['client', 'payments'])->orderByDesc('issue_date')->get();

        return $this->csv('invoices', [
            'Number', 'Client', 'Status', 'Issue Date', 'Due Date', 'Payment Terms',
            'Currency', 'Subtotal', 'Tax Rate', 'Tax Amount', 'Total', 'Paid', 'Balance', 'Notes', 'Created',
        ], $rows, fn (Invoice $i) => [
            $i->number, $i->client->name, $i->displayStatus(),
            $i->issue_date->format('Y-m-d'), $i->due_date?->format('Y-m-d'),
            $i->payment_terms ? str_replace('_', ' ', ucfirst($i->payment_terms)) : '',
            $i->currency_code ?? '',
            number_format($i->subtotal(), 2), $i->tax_exempt ? 'Exempt' : number_format((float) $i->tax_rate, 2).'%',
            number_format($i->taxAmount(), 2), number_format($i->amount, 2),
            number_format($i->paidAmount(), 2), number_format($i->balance(), 2),
            $i->notes, $i->created_at->format('Y-m-d'),
        ]);
    }

    public function payments(): StreamedResponse
    {
        $rows = Payment::with('invoice.client')->orderByDesc('paid_on')->get();

        return $this->csv('payments', [
            'Invoice', 'Client', 'Amount', 'Paid On', 'Method', 'Notes', 'Created',
        ], $rows, fn (Payment $p) => [
            $p->invoice->number, $p->invoice->client->name,
            number_format($p->amount, 2), $p->paid_on->format('Y-m-d'),
            $p->method, $p->notes, $p->created_at->format('Y-m-d'),
        ]);
    }

    public function invoicePdf(Invoice $invoice): Response
    {
        $invoice->load(['client', 'payments', 'items']);

        $displayStatus = $invoice->displayStatus();

        $pdf = app('dompdf.wrapper')->loadView('invoices.pdf', [
            'invoice' => $invoice,
            'studio' => Auth::user(),
            'displayStatus' => $displayStatus,
            'displayLabel' => str_replace('_', ' ', ucfirst($displayStatus)),
            'paid' => $invoice->paidAmount(),
            'balance' => $invoice->balance(),
            'currency' => $invoice->currency_code ?? Auth::user()->currencyCode(),
        ]);

        $pdf->getDomPDF()->setBasePath(public_path());

        return $pdf->download($invoice->number.'.pdf');
    }

    private function csv(string $name, array $headers, $rows, callable $map): StreamedResponse
    {
        $filename = $name.'-'.now()->format('Y-m-d').'.csv';

        $callback = function () use ($headers, $rows, $map) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $map($row));
            }
            fclose($out);
        };

        return ResponseFacade::stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
