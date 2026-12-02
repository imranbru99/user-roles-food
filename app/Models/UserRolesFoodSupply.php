<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesFoodSupply extends Model
{
    protected $table = 'b0140_supply';

    protected $fillable = ['supplier_name', 'preferred', 'contact_name', 'min_order', 'warehouse_name', 'tax_number'];

    protected $casts = ['preferred' => 'boolean'];
}
