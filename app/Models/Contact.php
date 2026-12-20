<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['sujet', 'email', 'message'])]
#[Hidden(['id'])]

class Contact extends Model
{
    protected $table = "contact";

    use HasFactory;
}
