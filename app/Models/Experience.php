<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $guarded = [];

protected static function booted(): void
{
    static::saved(fn () => \Illuminate\Support\Facades\Cache::forget('portfolio.experiences'));
    static::deleted(fn () => \Illuminate\Support\Facades\Cache::forget('portfolio.experiences'));
}
}
