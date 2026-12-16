<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    protected $table = 'warehouses';

    protected $fillable = [
        'code',
        'doc_code',
        'name',
        'manager_name',
        'address',
        'default_min_stock',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'warehouse_id');
    }
}