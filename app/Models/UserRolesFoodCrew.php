<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesFoodCrew extends Model
{
    protected $table = 'b0140_crew';

    protected $fillable = ['crew_name', 'hours_week', 'active_crew', 'station_name', 'skill_name', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
