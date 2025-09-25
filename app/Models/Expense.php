<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    // ... existing
    protected $fillable = [
        'amount', 'category', 'date', 'notes', 'user_id',  // Add user_id
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}