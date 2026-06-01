<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'event_type',
        'venue',
        'event_date',
        'start_time',
        'end_time',
        'short_description',
        'organiser_name',
        'meta_title',
        'meta_description',
        'status'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {

            // Auto Slug
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->title);
            }

            // SEO Fallback
            if (empty($event->meta_title)) {
                $event->meta_title = $event->title;
            }

            if (empty($event->meta_description)) {
                $event->meta_description = Str::limit(
                    strip_tags($event->short_description),
                    150
                );
            }
        });
    }
}