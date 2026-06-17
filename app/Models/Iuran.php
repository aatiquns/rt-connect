<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Iuran extends Model
{
    protected $fillable = ['warga_id', 'month', 'year', 'period', 'amount', 'status', 'payment_date'];

    public function warga()
    {
        return $this->belongsTo(Warga::class);
    }
}
