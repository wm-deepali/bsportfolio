<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {

            $table->id();

            $table->string('title');

            $table->string('slug')->unique();

            $table->enum('event_type', [
                'offline',
                'webinar'
            ]);

            $table->string('venue')->nullable();

            $table->date('event_date');

            $table->time('start_time');

            $table->time('end_time');

            $table->text('short_description')->nullable();

            $table->string('organiser_name');

            // SEO
            $table->string('meta_title')->nullable();

            $table->text('meta_description')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};