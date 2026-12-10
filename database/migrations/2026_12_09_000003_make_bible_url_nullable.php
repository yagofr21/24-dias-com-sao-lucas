<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE reading_days ALTER COLUMN bible_url DROP NOT NULL');

            return;
        }

        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys=OFF');
            DB::statement('CREATE TABLE reading_days_new (
                id integer primary key autoincrement not null,
                day_number integer not null,
                chapter_number integer not null,
                reading_date date not null,
                title varchar not null,
                slug varchar not null,
                bible_reference varchar not null,
                bible_url varchar,
                central_verse text,
                central_verse_reference varchar,
                excerpt text,
                content_markdown text,
                cover_image varchar,
                cover_image_alt varchar,
                cover_image_credit varchar,
                status varchar not null default \'draft\' check (status in (\'draft\', \'scheduled\', \'published\', \'archived\')),
                published_at datetime,
                created_at datetime,
                updated_at datetime
            )');
            DB::statement('INSERT INTO reading_days_new SELECT id,day_number,chapter_number,reading_date,title,slug,bible_reference,bible_url,central_verse,central_verse_reference,excerpt,content_markdown,cover_image,cover_image_alt,cover_image_credit,status,published_at,created_at,updated_at FROM reading_days');
            DB::statement('DROP TABLE reading_days');
            DB::statement('ALTER TABLE reading_days_new RENAME TO reading_days');
            DB::statement('CREATE UNIQUE INDEX reading_days_day_number_unique ON reading_days (day_number)');
            DB::statement('CREATE UNIQUE INDEX reading_days_chapter_number_unique ON reading_days (chapter_number)');
            DB::statement('CREATE UNIQUE INDEX reading_days_slug_unique ON reading_days (slug)');
            DB::statement('CREATE INDEX reading_days_status_published_at_index ON reading_days (status, published_at)');
            DB::statement("CREATE TRIGGER reading_numbers_INSERT BEFORE INSERT ON reading_days WHEN NEW.day_number NOT BETWEEN 1 AND 24 OR NEW.chapter_number NOT BETWEEN 1 AND 24 BEGIN SELECT RAISE(ABORT, 'reading numbers must be 1 to 24'); END");
            DB::statement("CREATE TRIGGER reading_numbers_UPDATE BEFORE UPDATE ON reading_days WHEN NEW.day_number NOT BETWEEN 1 AND 24 OR NEW.chapter_number NOT BETWEEN 1 AND 24 BEGIN SELECT RAISE(ABORT, 'reading numbers must be 1 to 24'); END");
            DB::statement('PRAGMA foreign_keys=ON');

            return;
        }

        Schema::table('reading_days', function (Blueprint $table) {
            $table->string('bible_url', 2048)->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("UPDATE reading_days SET bible_url = '' WHERE bible_url IS NULL");
            DB::statement('ALTER TABLE reading_days ALTER COLUMN bible_url SET NOT NULL');
        }
    }
};
