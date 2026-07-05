<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'short_description',
        'content',
        'author',
        'publish_date',
        'thumbnail',
        'views',
        'is_active',
    ];

    protected $casts = [
        'publish_date' => 'date', // otomatis jadi Carbon instance
    ];

    // Relationship ke kategori
    public function category()
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }

    // Auto-generate slug saat membuat berita
    public static function boot()
    {
        parent::boot();

        static::creating(function ($news) {
            $news->slug = Str::slug($news->title);
        });
    }
}
