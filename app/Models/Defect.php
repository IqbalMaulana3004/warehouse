<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Defect extends Model
{
    protected $table = 'defects';

    protected $fillable = [
        'item_id', 'inbound_id', 'defect_date', 'no_doc', 'qty',
        'remaining_qty', 'serial_number', 'device_status', 'location', 'remarks',
    ];

    public function inbound(): BelongsTo
    {
        return $this->belongsTo(Inbound::class, 'inbound_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}