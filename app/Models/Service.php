<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'icon',
        'meta_title',
        'meta_description',
        'image',
        'short_description',
        'content',
        'show_home',
        'status'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($service) {

            if (empty($service->slug)) {
                $service->slug = Str::slug($service->title);
            }

            if (empty($service->meta_title)) {
                $service->meta_title = $service->title;
            }

            if (empty($service->meta_description)) {
                $service->meta_description = Str::limit(
                    strip_tags($service->content),
                    150
                );
            }
        });
    }
}