<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class CustomerModel extends Model
{
    protected $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'profile_image',
        'status',
    ];
}
