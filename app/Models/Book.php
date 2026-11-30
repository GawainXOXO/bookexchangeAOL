<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'publisher',
        'publication_date',
        'pages',
        'weight_grams',
        'width_cm',
        'length_cm',
        'price',
        'stock',
        'image',
        'category_id',
        'format_id',
    ];

    protected $casts = [
        'publication_date' => 'date',
        'pages' => 'integer',
        'weight_grams' => 'integer',
        'width_cm' => 'float',
        'length_cm' => 'float',
        'price' => 'integer',
        'stock' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function format(): BelongsTo
    {
        return $this->belongsTo(Format::class);
    }

    public function readers(): BelongsToMany
    {
        return $this->belongsToMany(Reader::class)->withPivot('quantity')->withTimestamps();
    }

    /** Filter judul / penulis untuk kotak pencarian. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
                ->orWhere('author', 'like', "%{$term}%");
        });
    }

    /** URL gambar: gambar seed ada di public/images, upload ada di storage/. */
    public function getImageUrlAttribute(): string
    {
        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return Str::startsWith($this->image, 'images/')
            ? asset($this->image)
            : asset('storage/'.$this->image);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }
}
