<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    public const TYPES = [
        'cash' => 'Cash',
        'bank_transfer' => 'Bank Transfer',
        'mobile_wallet' => 'Mobile Wallet',
        'card' => 'Credit / Debit Card',
        'cheque' => 'Cheque',
        'other' => 'Other',
    ];

    protected $fillable = [
        'name',
        'type',
        'account_title',
        'account_number',
        'iban',
        'bank_name',
        'branch_code',
        'instructions',
        'status',
    ];

    /**
     * Human-readable label for the payment method type.
     */
    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst(str_replace('_', ' ', $this->type));
    }
}
