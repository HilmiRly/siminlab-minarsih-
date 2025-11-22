<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'item_id',
        'loan_date',
        'return_date',
        'status',
    ];
    
    // Relasi dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan Item
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

}
