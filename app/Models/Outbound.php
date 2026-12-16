<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Outbound extends Model
{
    protected $table = 'outbounds';

    protected $fillable = [
        'bastb_id', 'item_id', 'outbound_date',
        'qty', 'sn_msisdn', 'anydesk', 'location','source_type','source_id',
    ];

    public function bastb(): BelongsTo
    {
        return $this->belongsTo(Bastb::class, 'bastb_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}