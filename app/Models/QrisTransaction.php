<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Database\Eloquent\Model;

class QrisTransaction extends Model
{
    use HasHashSlug;

    protected $table = 'qris_transaction';
    protected $fillable = [
        'trx_time',
        'trx_id',
        'merchant_name',
        'terminal_id',
        'phone_no',
        'trx_amount',
        'owner_nik'
    ];
}
