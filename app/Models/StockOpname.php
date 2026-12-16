<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpname extends Model
{
    protected $table = 'stock_opnames';

    protected $fillable = [
        'item_id', 'source_type', 'source_id', 'sn_msisdn', 'imei_iccid',
        'qty', 'status', 'pass_email', 'pic', 'lokasi_wh',
        'opname_date', 'periode', 'keterangan',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}