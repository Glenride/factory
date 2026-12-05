<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $table = 'am_pages';

    protected $fillable = [
        'user_id', 'slug', 'title', 'offer', 'audience', 'why', 'proof',
        'cta', 'contact', 'brief', 'status', 'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function revisions()
    {
        return $this->hasMany(PageRevision::class, 'page_id');
    }

    public function flags()
    {
        return $this->hasMany(CopyReviewFlag::class, 'page_id');
    }

    public function views()
    {
        return $this->hasMany(PageView::class, 'page_id');
    }

    public function contacts()
    {
        return $this->hasMany(PageContact::class, 'page_id');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * The first line under the headline, used as the page's meta and share
     * description. Trimmed to 160 characters, the usual search length.
     */
    public function metaDescription(): string
    {
        $line = (string) ($this->offer ?: $this->audience ?: $this->why ?: $this->proof);
        $line = trim((string) preg_replace('/\s+/', ' ', $line));

        return mb_substr($line, 0, 160);
    }

    /**
     * Plain HTML of the page, exactly what a visitor sees. Used for the
     * preview and for Export HTML.
     */
    public function toPlainHtml(): string
    {
        $esc = fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

        $lines = [];
        $lines[] = '<h1>'.$esc($this->title).'</h1>';

        if ($this->offer !== '') {
            $lines[] = '<p>'.$esc($this->offer).'</p>';
        }

        if ($this->audience !== '') {
            $lines[] = '<p>Who it is for: '.$esc($this->audience).'</p>';
        }

        if ($this->why !== '') {
            $lines[] = '<p>Why it matters: '.$esc($this->why).'</p>';
        }

        if ($this->proof !== '') {
            $lines[] = '<p>'.$esc($this->proof).'</p>';
        }

        if ($this->cta !== '') {
            $lines[] = '<p>'.$esc($this->cta).'</p>';
        }

        if ($this->contact !== '') {
            $lines[] = '<p>Contact: '.$esc($this->contact).'</p>';
        }

        return implode("\n", $lines);
    }
}
