<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesFoodParty extends Model
{
    protected $table = 'b0140_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'window_start', 'sequence_no'];

    protected $casts = ['window_start' => 'datetime'];
}
