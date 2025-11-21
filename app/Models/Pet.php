<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'species', 'breed', 'age', 'sex', 'owner_name', 'owner_contact', 'visit_reason', 'status', 'date_of_visit'];
}
