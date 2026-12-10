<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->boolean('is_admin')->default(false));
        Schema::create('reading_days', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('day_number')->unique();
            $table->unsignedTinyInteger('chapter_number')->unique();
            $table->date('reading_date');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('bible_reference');
            $table->string('bible_url', 2048);
            $table->text('central_verse')->nullable();
            $table->string('central_verse_reference')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content_markdown')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('cover_image_alt')->nullable();
            $table->string('cover_image_credit')->nullable();
            $table->enum('status', ['draft', 'scheduled', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'published_at']);
        });
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE reading_days ADD CONSTRAINT reading_numbers CHECK (day_number BETWEEN 1 AND 24 AND chapter_number BETWEEN 1 AND 24)');
        } elseif (DB::getDriverName() === 'sqlite') {
            foreach (['INSERT', 'UPDATE'] as $event) {
                DB::unprepared("CREATE TRIGGER reading_numbers_{$event} BEFORE {$event} ON reading_days WHEN NEW.day_number NOT BETWEEN 1 AND 24 OR NEW.chapter_number NOT BETWEEN 1 AND 24 BEGIN SELECT RAISE(ABORT, 'reading numbers must be 1 to 24'); END");
            }
        }
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('slug')->unique();
            $table->longText('content_markdown');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
        Schema::dropIfExists('reading_days');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
