@extends('admin.layouts.app')

@section('title')
    Projects
@endsection

@section('css')
    <style>
        .settings-header {
            background: linear-gradient(135deg, var(--rn-teal-700), var(--rn-teal-900));
            border-radius: 16px;
            padding: 24px 32px;
            color: #fff;
            margin-bottom: 22px;
            box-shadow: 0 10px 28px rgba(10, 65, 71, .18);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
        }

        .settings-header::after {
            content: "";
            position: absolute;
            right: -40px;
            top: -40px;
            width: 160px;
            height: 160px;
            background: rgba(225, 85, 79, .18);
            border-radius: 50%;
        }

        .settings-header h1 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            margin: 0;
            font-size: 1.5rem;
        }

        .settings-header p {
            margin: 4px 0 0;
            color: rgba(255, 255, 255, .8);
            font-size: .9rem;
        }

        .btn-rn-add {
            background: linear-gradient(135deg, var(--rn-coral-500), var(--rn-coral-600)) !important;
            border: none !important;
            color: #fff !important;
            border-radius: 9px;
            padding: 10px 20px;
            font-weight: 600 !important;
            box-shadow: 0 6px 16px rgba(225, 85, 79, .3);
            transition: transform .18s ease, box-shadow .18s ease;
            position: relative;
            z-index: 1;
        }

        .btn-rn-add:hover {
            transform: translateY(-2px);
            color: #fff !important;
            box-shadow: 0 10px 22px rgba(225, 85, 79, .38);
        }

        .rn-table-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(10, 65, 71, .08);
            overflow: hidden;
        }

        .rn-table-card .card-body {
            padding: 22px;
        }

        .rn-table thead th {
            background: var(--rn-teal-900);
            color: #fff;
            border: none;
            font-weight: 600;
            font-size: .85rem;
            text-transform: uppercase;
            letter-spacing: .03em;
            vertical-align: middle;
        }

        .rn-table tbody tr:hover {
            background-color: var(--rn-mint-50) !important;
        }

        .rn-table td {
            vertical-align: middle;
            font-size: .9rem;
            color: var(--rn-ink-900);
        }

        .amount-chip {
            font-weight: 700;
            color: var(--rn-teal-700);
        }

        .btn-rn-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .btn-rn-view { background: var(--rn-teal-400) !important; color: #fff !important; }
        .btn-rn-pdf  { background: var(--rn-coral-500) !important; color: #fff !important; }
        .btn-rn-edit { background: var(--rn-teal-600) !important; color: #fff !important; }
        .btn-rn-delete { background: var(--rn-coral-600) !important; color: #fff !important; }

        .type-chip {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .03em;
        }
        .type-chip.quotation { background: var(--rn-mint-100); color: var(--rn-teal-700); }
        .type-chip.invoice { background: #E8EEFB; color: #2C4C8A; }
        .type-chip.delivery_challan { background: #FFF1E6; color: #B4600F; }

        .btn-rn-icon:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(10, 65, 71, .2);
            color: #fff !important;
        }
    </style>
@endsection

@section('content')
    <section class="content pt-4">
        <div class="container-fluid">

            <div class="settings-header">
                <div>
                    <h1><i class="fas fa-file-invoice-dollar mr-2"></i>Projects</h1>
                    <p>Create and manage all your customer projects.</p>
                </div>
                @can('create quotation')
                    <a href="{{ route('admin.quotations.create') }}" class="btn btn-rn-add">
                        <i class="fa fa-plus mr-1"></i> New Project
                    </a>
                @endcan
            </div>

            @php
                $docTypeLabels = [
                    'quotation' => 'Quotation',
                    'invoice' => 'Invoice',
                    'delivery_challan' => 'Delivery Challan',
                ];
            @endphp

            <div class="card rn-table-card">
                <div class="card-body">
                    <table class="table table-bordered rn-table">
                        <thead>
                            <tr>
                                <th>Sl</th>
                                <th>Project No</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Subject</th>
                                <th class="text-right">Grand Total</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($quotations as $quotation)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $quotation->quotation_no }}</strong></td>
                                    <td><span class="type-chip {{ $quotation->type ?? 'quotation' }}">{{ $docTypeLabels[$quotation->type ?? 'quotation'] ?? 'Quotation' }}</span></td>
                                    <td>{{ $quotation->quotation_date->format('d M, Y') }}</td>
                                    <td>{{ $quotation->client_name }}</td>
                                    <td>{{ $quotation->subject ?? '—' }}</td>
                                    <td class="text-right amount-chip">{{ number_format($quotation->grand_total, 2) }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.quotations.preview', $quotation->id) }}" target="_blank"
                                            class="btn-rn-icon btn-rn-view" title="Preview">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.quotations.pdf', $quotation->id) }}"
                                            class="btn-rn-icon btn-rn-pdf" title="Download PDF">
                                            <i class="fa fa-file-pdf"></i>
                                        </a>
                                        @can('edit quotation')
                                            <a href="{{ route('admin.quotations.edit', $quotation->id) }}"
                                                class="btn-rn-icon btn-rn-edit" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        @endcan
                                        @can('delete quotation')
                                            <form id="delete-form-{{ $quotation->id }}"
                                                action="{{ route('admin.quotations.destroy', $quotation->id) }}"
                                                method="POST" style="display: none;">
                                                @csrf @method('DELETE')
                                            </form>
                                            <a href="#" class="btn-rn-icon btn-rn-delete delete-btn"
                                                data-id="{{ $quotation->id }}" title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">No quotations yet. Create your first one!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $quotations->links() }}
                </div>
            </div>

        </div>
    </section>
@endsection