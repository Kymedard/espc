<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class SearchIndex extends Model
{
    use HasFactory, Searchable;

    protected $fillable = [
        'searchable_type',
        'searchable_id',
        'title',
        'content',
        'url',
        'meta'
    ];

    protected $casts = [
        'meta' => 'array'
    ];

    /**
     * Get the indexable data array for the model.
     *
     * @return array
     */
    public function toSearchableArray()
    {
        return [
            'title' => $this->title,
            'content' => $this->content,
            'url' => $this->url,
            'meta' => $this->meta
        ];
    }

    /**
     * Modify the query used to retrieve models when making all of the models searchable.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function makeAllSearchableUsing($query)
    {
        return $query->with($this->searchable_type === 'post' ? 'category' : []);
    }
}
