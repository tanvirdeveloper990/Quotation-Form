<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class QuotationController extends Controller
{
    public function __construct()
    {
        // Remove/comment these out if you haven't run the QuotationPermissionSeeder yet.
        $this->middleware('permission:view quotation')->only(['index', 'show', 'preview']);
        $this->middleware('permission:create quotation')->only(['create', 'store']);
        $this->middleware('permission:edit quotation')->only(['edit', 'update']);
        $this->middleware('permission:delete quotation')->only('destroy');
    }

    public function index()
    {
        $quotations = Quotation::latest()->paginate(15);

        return view('admin.quotations.index', compact('quotations'));
    }

    public function create()
    {
        $nextNo = Quotation::generateQuotationNo();

        return view('admin.quotations.create', compact('nextNo'));
    }

    private function rules(): array
    {
        return [
            'quotation_no' => 'required|string|max:255',
            'quotation_date' => 'required|date',
            'type' => 'required|in:quotation,invoice,delivery_challan',
            'client_name' => 'required|string|max:255',
            'client_address' => 'nullable|string',
            'client_attn' => 'nullable|string|max:255',
            'client_designation' => 'nullable|string|max:255',
            'client_phone' => 'nullable|string|max:50',
            'client_email' => 'nullable|email|max:255',
            'subject' => 'nullable|string|max:255',
            'intro_note' => 'nullable|string|max:1000',
            'closing_note' => 'nullable|string|max:1000',
            'site_address' => 'nullable|string',
            'terms_validity' => 'nullable|string',
            'terms_delivery' => 'nullable|string',
            'terms_payment' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.qty' => 'required|numeric|min:0',
            'items.*.unit' => 'nullable|string|max:20',
            'items.*.unit_price' => 'required|numeric|min:0',
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($validated) {
            $grandTotal = 0;
            foreach ($validated['items'] as $item) {
                $grandTotal += $item['qty'] * $item['unit_price'];
            }

            $quotation = Quotation::create([
                ...collect($validated)->except('items')->toArray(),
                'grand_total' => $grandTotal,
                'created_by' => auth('admin')->id(),
            ]);

            foreach ($validated['items'] as $i => $item) {
                $quotation->items()->create([
                    'sl_no' => $i + 1,
                    'description' => $item['description'],
                    'qty' => $item['qty'],
                    'unit' => $item['unit'] ?? 'Pcs',
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['qty'] * $item['unit_price'],
                ]);
            }
        });

        return redirect()->route('admin.quotations.index')->with('success', 'Quotation created successfully');
    }

    public function edit($id)
    {
        $quotation = Quotation::with('items')->findOrFail($id);

        return view('admin.quotations.edit', compact('quotation'));
    }

    public function update(Request $request, $id)
    {
        $quotation = Quotation::findOrFail($id);
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($validated, $quotation) {
            $grandTotal = 0;
            foreach ($validated['items'] as $item) {
                $grandTotal += $item['qty'] * $item['unit_price'];
            }

            $quotation->update([
                ...collect($validated)->except('items')->toArray(),
                'grand_total' => $grandTotal,
            ]);

            $quotation->items()->delete();
            foreach ($validated['items'] as $i => $item) {
                $quotation->items()->create([
                    'sl_no' => $i + 1,
                    'description' => $item['description'],
                    'qty' => $item['qty'],
                    'unit' => $item['unit'] ?? 'Pcs',
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['qty'] * $item['unit_price'],
                ]);
            }
        });

        return redirect()->route('admin.quotations.index')->with('success', 'Quotation updated successfully');
    }

    public function destroy($id)
    {
        Quotation::findOrFail($id)->delete();

        return redirect()->route('admin.quotations.index')->with('success', 'Quotation deleted successfully');
    }

    /**
     * Preview the quotation in the browser (HTML), same layout as the PDF.
     */
    public function preview($id)
    {
        $quotation = Quotation::with('items')->findOrFail($id);
        $setting = Setting::first();
        $forPdf = false;

        return view('admin.quotations.pdf', compact('quotation', 'setting', 'forPdf'));
    }

    /**
     * Download a real PDF file (requires: composer require barryvdh/laravel-dompdf)
     */
    public function pdf($id)
    {
        $quotation = Quotation::with('items')->findOrFail($id);
        $setting = Setting::first();
        $forPdf = true;

        $pdf = Pdf::loadView('admin.quotations.pdf', compact('quotation', 'setting', 'forPdf'))
            ->setPaper('a4');

        return $pdf->download('Quotation-' . $quotation->quotation_no . '.pdf');
    }
}