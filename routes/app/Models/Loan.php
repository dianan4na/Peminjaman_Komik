<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'comic_id',
        'borrower_name',
        'quantity',
        'borrowed_at',
        'returned_at',
    ];

    public function comic()
    {
        return $this->belongsTo(Comic::class);
    }
}
