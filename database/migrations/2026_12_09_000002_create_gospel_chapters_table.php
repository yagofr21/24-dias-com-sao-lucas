<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gospel_chapters', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('chapter_number')->unique();
            $table->string('reference');
            $table->string('translation_name')->nullable();
            $table->string('translation_reference')->nullable();
            $table->longText('content')->nullable();
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE gospel_chapters ADD CONSTRAINT gospel_chapter_number CHECK (chapter_number BETWEEN 1 AND 24)');
        } elseif (DB::getDriverName() === 'sqlite') {
            foreach (['INSERT', 'UPDATE'] as $event) {
                DB::unprepared("CREATE TRIGGER gospel_chapter_number_{$event} BEFORE {$event} ON gospel_chapters WHEN NEW.chapter_number NOT BETWEEN 1 AND 24 BEGIN SELECT RAISE(ABORT, 'chapter number must be 1 to 24'); END");
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gospel_chapters');
    }
};
