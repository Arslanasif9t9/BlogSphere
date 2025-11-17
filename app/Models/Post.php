<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'status',
        'author_id',
        'published_at',
        'meta_title',
        'meta_description',
        'views_count'
    ];

    protected $dates = ['published_at'];

    // Relationship with author
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // Relationship with categories
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'post_categories');
    }

    // Relationship with tags
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'post_tags');
    }

    // Scope for published posts
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Get reading time
    public function getReadingTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->content));
        return ceil($wordCount / 200); // 200 words per minute
    }
}