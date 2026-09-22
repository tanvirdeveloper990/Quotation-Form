@extends('admin.layouts.app')

@section('title')
    Edit Project
@endsection

@section('css')
    @include('admin.quotations._styles')
@endsection

@section('content')
    <section class="content pt-4">
        <div class="container-fluid">

            <div class="settings-header">
                <div>
                    <h1><i class="fas fa-file-invoice-dollar mr-2"></i>Edit Project</h1>
                    <p>{{ $quotation->quotation_no }}</p>
                </div>
                <a href="{{ route('admin.quotations.index') }}" class="btn btn-rn-back">
                    <i class="fa fa-angle-left mr-1"></i> Back
                </a>
            </div>

            <div class="card settings-section">
                <div class="card-header">
                    <span class="icon-badge"><i class="fas fa-file-invoice-dollar"></i></span>
                    <h3 class="card-title">Project Details</h3>
                </div>
                <div class="card-body">
                    <div id="quotation-app"
                        data-quotation="{{ $quotation->toJson() }}"
                        data-store-url="{{ route('admin.quotations.store') }}"
                        data-update-url="{{ route('admin.quotations.update', $quotation->id) }}"
                        data-cancel-url="{{ route('admin.quotations.index') }}"
                        data-csrf="{{ csrf_token() }}">
                        <p class="text-center text-muted py-5">Loading form…</p>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection

@section('vite')
    @vite(['resources/js/quotation.js'])
@endsection