<?php

namespace App\Models;

use BenBjurstrom\PgvectorScout\Models\Concerns\HasEmbeddings;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use HasEmbeddings, Searchable, HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'google_feed_data' => 'array',
        ];
    }

    public function searchableAs(): string
    {
        return app()->isProduction() ? 'openai' : 'ollama';
    }

    public function toSearchableArray(): array
    {
        $labels = [];
        for ($i = 0; $i <= 5; $i++) {
            $k = "custom_label_{$i}";
            if (!empty($this->google_feed_data[$k])) {
                $labels[] = trim((string) $this->google_feed_data[$k]);
            }
        }

        $productType = isset($this->google_feed_data['product_type']) ? str_replace(['>', '/'], [' > ', ' / '], (string) $this->google_feed_data['product_type']) : '';

        return [
            'Title'       => $this->google_feed_data['title'] ?? '',
            'Description' => $this->google_feed_data['description'] ?? '',
            'Brand'       => strtoupper($this->google_feed_data['brand'] ?? ''),
            'Categories'  => strtoupper($productType),
            'Color'       => strtoupper($this->google_feed_data['color'] ?? ''),
            'Size'        => strtoupper($this->google_feed_data['size'] ?? ''),
            'Labels'      => $labels,
        ];
    }

    public function scoutMetadata(): array
    {
        return [];
    }
}
