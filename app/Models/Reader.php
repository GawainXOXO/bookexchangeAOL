<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Reader extends Model
{
    use HasFactory;

    public const SHIPPING_OPTIONS = ['Reguler', 'Express', 'Ambil di toko'];

    public const PAYMENT_METHODS = ['Transfer Bank', 'E-Wallet', 'COD'];

    protected $fillable = [
        'name',
        'email',
        'address',
        'shipping',
        'payment_method',
    ];

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class)->withPivot('quantity')->withTimestamps();
    }
}
