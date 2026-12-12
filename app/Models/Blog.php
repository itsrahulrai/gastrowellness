<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'admin_id', 'blog_category_id', 'title', 'slug', 'excerpt',
        'body', 'thumbnail', 'tags', 'status', 'meta_title',
        'meta_description', 'views', 'published_at',
    ];

    protected $casts = [
        'tags'         => 'array',
        'published_at' => 'datetime',
    ];

    public function admin(): BelongsTo        { return $this->belongsTo(Admin::class); }
    public function blogCategory(): BelongsTo { return $this->belongsTo(BlogCategory::class); }
    public function category(): BelongsTo     { return $this->belongsTo(BlogCategory::class, 'blog_category_id'); }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            if (str_starts_with($this->thumbnail, 'template/')) {
                return base_public_url($this->thumbnail);
            }
            if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
                return $this->thumbnail;
            }
            return asset('public/storage/' . $this->thumbnail);
        }
        return base_public_url('template/media/blogs/1.png');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->thumbnail_url;
    }

    public function getReadTimeAttribute(): string
    {
        $words = str_word_count(strip_tags($this->body ?? $this->excerpt ?? ''));
        $minutes = max(1, (int) ceil($words / 180));
        return "{$minutes} min read";
    }

    public function scopePublished($q) { return $q->where('status', 'published'); }
}
