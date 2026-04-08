<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'link'
    ];

    /**
     * Get the logo URL.
     *
     * @return string
     */
    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return asset('storage/partners/' . $this->logo);
        }

        return 'https://via.placeholder.com/200x100/4F46E5/FFFFFF?text=' . urlencode($this->name);
    }
}
