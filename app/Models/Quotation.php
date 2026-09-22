<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'quotation_no', 'quotation_date', 'type',
        'client_name', 'client_address', 'client_attn', 'client_designation',
        'client_phone', 'client_email',
        'subject', 'intro_note', 'closing_note', 'site_address',
        'grand_total',
        'terms_validity', 'terms_delivery', 'terms_payment',
        'created_by',
    ];

    protected $casts = [
        'quotation_date' => 'date',
        'grand_total' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(QuotationItem::class)->orderBy('sl_no');
    }

    /**
     * Simple auto-incrementing quotation number, e.g. QUO-2026-0001
     */
    public static function generateQuotationNo(): string
    {
        $last = self::orderBy('id', 'desc')->first();
        $next = $last ? $last->id + 1 : 1;

        return 'QUO-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}