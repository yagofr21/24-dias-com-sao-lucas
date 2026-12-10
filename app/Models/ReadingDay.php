<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Support\Markdown;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ReadingDay extends Model
{
    use HasFactory;

    protected $fillable = ['day_number', 'chapter_number', 'reading_date', 'title', 'slug', 'bible_reference', 'bible_url', 'central_verse', 'central_verse_reference', 'excerpt', 'content_markdown', 'cover_image', 'cover_image_alt', 'cover_image_credit', 'status', 'published_at'];

    protected function casts(): array
    {
        return ['status' => PublicationStatus::class, 'reading_date' => 'immutable_date', 'published_at' => 'immutable_datetime'];
    }

    public function scopePubliclyAvailable(Builder $query): Builder
    {
        return $query->whereIn('status', [PublicationStatus::Published->value, PublicationStatus::Scheduled->value])
            ->whereNotNull('published_at')->where('published_at', '<=', now('UTC'));
    }

    public function gospelChapter(): BelongsTo
    {
        return $this->belongsTo(GospelChapter::class, 'chapter_number', 'chapter_number');
    }

    public function renderedContent(): string
    {
        return Markdown::render($this->content_markdown ?? '');
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(preg_match_all('/\p{L}+/u', strip_tags($this->renderedContent())) / 180));
    }

    public function coverUrl(): ?string
    {
        return $this->cover_image ? Storage::disk(config('filesystems.default'))->url($this->cover_image) : null;
    }
}
