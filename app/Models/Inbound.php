<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inbound extends Model
{
    protected $table = 'inbounds';

    protected $fillable = [
        'item_id', 'inbound_date', 'qty', 'device_status',
        'batch', 'no_box', 'sn_msisdn', 'imei_iccid',
        'location', 'anydesk', 'remarks','remaining_qty',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}