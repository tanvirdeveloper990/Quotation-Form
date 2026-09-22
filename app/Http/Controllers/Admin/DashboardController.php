<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;

class DashboardController extends Controller
{
    public function index()
    {
        $quotationCount = Quotation::where('type', 'quotation')->count();
        $invoiceCount = Quotation::where('type', 'invoice')->count();
        $deliveryChallanCount = Quotation::where('type', 'delivery_challan')->count();

        $recentQuotations = Quotation::latest()->take(8)->get();

        return view('admin.dashboard', compact(
            'quotationCount',
            'invoiceCount',
            'deliveryChallanCount',
            'recentQuotations'
        ));
    }
}