<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quotation_no')->unique();
            $table->date('quotation_date');

            // Client / Bill To info
            $table->string('client_name');
            $table->text('client_address')->nullable();
            $table->string('client_attn')->nullable();
            $table->string('client_designation')->nullable();
            $table->string('client_phone')->nullable();
            $table->string('client_email')->nullable();

            // Offer details
            $table->string('subject')->nullable();
            $table->text('site_address')->nullable();

            $table->decimal('grand_total', 15, 2)->default(0);

            // Terms & conditions
            $table->text('terms_validity')->nullable();
            $table->text('terms_delivery')->nullable();
            $table->text('terms_payment')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};