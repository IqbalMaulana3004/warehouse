<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bastb extends Model
{
    protected $table = 'bastbs';

    protected $fillable = [
        'bastb_no', 'bastb_date', 'project_id',
        'to_lokal', 'shipper', 'no_resi', 'city', 'notes',
    ];

    public function outbounds(): HasMany
    {
        return $this->hasMany(Outbound::class, 'bastb_id');
    }
}