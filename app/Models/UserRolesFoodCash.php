<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesFoodCash extends Model
{
    protected $table = 'b0140_cash';

    protected $fillable = ['money_title', 'tax_amount', 'method_name', 'money_state', 'reference_code', 'chase_on'];

    protected $casts = ['tax_amount' => 'decimal:2', 'chase_on' => 'date'];
}
