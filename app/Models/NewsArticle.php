<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsArticle extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'date_label',
        'image',
        'excerpt',
        'body',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return list<string>
     */
    public function paragraphs(): array
    {
        $parts = preg_split('/\R{2,}/', trim($this->body)) ?: [];

        return array_values(array_filter(array_map('trim', $parts)));
    }
}
