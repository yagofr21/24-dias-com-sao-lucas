<?php

namespace App\Models;

use App\Support\Markdown;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['title', 'subtitle', 'slug', 'content_markdown'];

    public function renderedContent(): string
    {
        return Markdown::render($this->content_markdown);
    }
}
