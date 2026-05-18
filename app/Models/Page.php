<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'button_text',
        'button_link',
        'status',
    ];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}
