<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    //
    protected $fillnable = ['name', 'tagline', 'about', 'address', 'phone', 'email'];
}
