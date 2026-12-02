<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesFoodDiary extends Model
{
    protected $table = 'b0140_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'cost_impact', 'happened_on', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
