<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'app_name',
        'tagline',
        'logo',
        'favicon',
        'theme',
        'company_email',
        'company_phone',
        'company_address'
    ];
}
