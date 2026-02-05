<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = [
        'module_name',
        'description',
        'url',
        'icon',
        'order',
    ];

    public function role()
    {
        return $this->belongsToMany(Role::class);
    }

}
