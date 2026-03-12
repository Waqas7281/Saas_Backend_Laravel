<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Tenant extends Model
{
    //
    protected $fillable = [
        'name',
        'domain',
        'subdomain',
        'email',
        'logo',
        'phone',
        'address',
        'status',
        'settings'
    ];

    protected $casts = [
        'settings' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function users(){
        return $this->hasMany(User::class);
    }

}
