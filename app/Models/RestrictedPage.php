<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestrictedPage extends Model
{
    protected $table = 'restricted_pages';

    protected $fillable = [
        'page',
        'redirectTo',
    ];
}
