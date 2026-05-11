<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('full_name', 'email', 'phone')]
class Volunteer extends Model
{
    use SoftDeletes;

    /** @use HasFactory<\Database\Factories\VolunteerFactory> */
    use HasFactory;
}
