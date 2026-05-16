<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'item_id', 
        'quantity',
        'invoice_number', 
        'shipping_address', 
        'postal_code', 
        'total_price' 
    ];

    // Relasi: Faktur ini milik barang apa
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}