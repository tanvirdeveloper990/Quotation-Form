@extends('admin.layouts.app')

@section('title')
    Dashboard
@endsection

@section('css')
    <style>
        /* ---- Entrance keyframes ---- */
        @keyframes rn-fade-up {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes rn-fade-in {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        @keyframes rn-pop-in {
            0%   { opacity: 0; transform: scale(.94); }
            100% { opacity: 1; transform: scale(1); }
        }

        @media (prefers-reduced-motion: reduce) {
            .stat-card-anim, .rn-recent-card, .rn-row-anim, .rn-empty-anim {
                animation: none !important;
            }
        }

        /* ---- Stat cards: staggered pop-in ---- */
        .stat-card-anim {
            animation: rn-pop-in .5s cubic-bezier(.22, 1, .36, 1) both;
        }
        .stat-row .col-lg-4:nth-child(1) .stat-card-anim { animation-delay: .05s; }
        .stat-row .col-lg-4:nth-child(2) .stat-card-anim { animation-delay: .15s; }
        .stat-row .col-lg-4:nth-child(3) .stat-card-anim { animation-delay: .25s; }

        /* subtle continuous float on the stat icon, on top of the base theme's hover-only float */
        .stat-card-anim .icon {
            transition: transform .3s ease;
        }
        .stat-card-anim:hover .icon {
            transform: scale(1.08) rotate(-4deg);
        }

        /* ---- Recent Projects card ---- */
        .rn-recent-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(10, 65, 71, .08);
            overflow: hidden;
            animation: rn-fade-up .6s cubic-bezier(.22, 1, .36, 1) both;
            animation-delay: .35s;
        }

        .rn-recent-card .card-header {
            background: linear-gradient(90deg, var(--rn-teal-600), var(--rn-teal-700)) !important;
            border: none !important;
            padding: 14px 20px;
        }

        .rn-recent-card .card-title {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
        }

        .rn-recent-card .card-body {
            padding: 0;
        }

        .rn-table thead th {
            background: var(--rn-teal-900);
            color: #fff;
            border: none;
            font-weight: 600;
            font-size: .82rem;
            text-transform: uppercase;
            letter-spacing: .03em;
        }

        .rn-table td {
            vertical-align: middle;
            font-size: .88rem;
        }

        /* ---- Table rows: staggered fade-up, plus a smooth hover lift ---- */
        .rn-row-anim {
            animation: rn-fade-up .45s ease both;
            transition: background-color .15s ease, transform .15s ease, box-shadow .15s ease;
        }

        .rn-table tbody tr:hover {
            background-color: var(--rn-mint-50) !important;
            transform: translateX(2px);
        }

        .amount-chip {
            font-weight: 700;
            color: var(--rn-teal-700);
        }

        .type-chip {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .03em;
            transition: transform .15s ease;
        }
        .rn-table tbody tr:hover .type-chip {
            transform: scale(1.05);
        }
        .type-chip.quotation { background: var(--rn-mint-100); color: var(--rn-teal-700); }
        .type-chip.invoice { background: #E8EEFB; color: #2C4C8A; }
        .type-chip.delivery_challan { background: #FFF1E6; color: #B4600F; }

        /* ---- Empty state ---- */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--rn-ink-500, #64708A);
            animation: rn-fade-in .6s ease both .2s;
        }

        @keyframes rn-empty-float {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-8px); }
        }

        .empty-state i {
            font-size: 2.4rem;
            opacity: .3;
            margin-bottom: 10px;
            display: block;
            animation: rn-empty-float 2.6s ease-in-out infinite;
        }

        .empty-state a {
            color: var(--rn-teal-700);
            font-weight: 600;
        }
    </style>
@endsection

@section('content')

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            {{-- ===================== TYPE COUNT CARDS ===================== --}}
            <div class="row stat-row">

                <div class="col-lg-4 col-6">
                    <div class="small-box stat-card-teal-dark stat-card-anim">
                        <div class="inner">
                            <h3 class="rn-counter" data-count="{{ $quotationCount }}">0</h3>
                            <p>Quotations</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        @can('view quotation')
                            <a href="{{ route('admin.quotations.index') }}" class="small-box-footer">
                                View all <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        @endcan
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box stat-card-teal stat-card-anim">
                        <div class="inner">
                            <h3 class="rn-counter" data-count="{{ $invoiceCount }}">0</h3>
                            <p>Invoices</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        @can('view quotation')
                            <a href="{{ route('admin.quotations.index') }}" class="small-box-footer">
                                View all <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        @endcan
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box stat-card-coral stat-card-anim">
                        <div class="inner">
                            <h3 class="rn-counter" data-count="{{ $deliveryChallanCount }}">0</h3>
                            <p>Delivery Challans</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-receipt"></i>
                        </div>
                        @can('view quotation')
                            <a href="{{ route('admin.quotations.index') }}" class="small-box-footer">
                                View all <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        @endcan
                    </div>
                </div>

            </div>

            {{-- ===================== RECENT PROJECTS ===================== --}}
            @php
                $docTypeLabels = [
                    'quotation' => 'Quotation',
                    'invoice' => 'Invoice',
                    'delivery_challan' => 'Delivery Challan',
                ];
            @endphp
            <div class="row">
                <div class="col-lg-12">
                    <div class="card rn-recent-card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-clock mr-2"></i>Recent Projects</h3>
                        </div>
                        <div class="card-body">
                            @if ($recentQuotations->isEmpty())
                                <div class="empty-state">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                    No projects yet.
                                    @can('create quotation')
                                        <br>
                                        <a href="{{ route('admin.quotations.create') }}">Create your first one →</a>
                                    @endcan
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-bordered rn-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>Project No</th>
                                                <th>Type</th>
                                                <th>Client</th>
                                                <th>Date</th>
                                                <th class="text-right">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($recentQuotations as $quotation)
                                                <tr class="rn-row-anim" style="animation-delay: {{ $loop->index * 0.06 }}s;">
                                                    <td>
                                                        <a href="{{ route('admin.quotations.preview', $quotation->id) }}" target="_blank">
                                                            <strong>{{ $quotation->quotation_no }}</strong>
                                                        </a>
                                                    </td>
                                                    <td><span class="type-chip {{ $quotation->type ?? 'quotation' }}">{{ $docTypeLabels[$quotation->type ?? 'quotation'] ?? 'Quotation' }}</span></td>
                                                    <td>{{ $quotation->client_name }}</td>
                                                    <td>{{ $quotation->quotation_date->format('d M, Y') }}</td>
                                                    <td class="text-right amount-chip">{{ number_format($quotation->grand_total, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

@section('script')
    <script>
        // Smoothly counts each stat card's number up from 0 to its data-count
        // value when the dashboard first loads.
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.rn-counter');

            counters.forEach(function(el, i) {
                const target = parseFloat(el.getAttribute('data-count')) || 0;
                const duration = 900; // ms
                // Let the count-up start slightly after its card has popped in,
                // so the two animations feel connected rather than racing.
                const startDelay = i * 100 + 150;

                setTimeout(function() {
                    const startTime = performance.now();

                    function tick(now) {
                        const progress = Math.min((now - startTime) / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        const value = Math.round(eased * target);
                        el.textContent = value.toLocaleString();

                        if (progress < 1) {
                            requestAnimationFrame(tick);
                        } else {
                            el.textContent = target.toLocaleString();
                        }
                    }

                    requestAnimationFrame(tick);
                }, startDelay);
            });
        });
    </script>
@endsection

@endsection