<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesFoodRecord extends Model
{
    protected $table = 'b0140_record';

    protected $fillable = ['ticket_no', 'table_code', 'course_name', 'bill_total', 'reference_code', 'owner_name'];

    protected $casts = ['bill_total' => 'decimal:2'];
}
