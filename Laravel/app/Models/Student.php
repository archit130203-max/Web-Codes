<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    // Only these columns can be filled from a form
    protected $fillable = ['roll_no', 'name', 'email', 'branch', 'semester', 'marks'];
}
