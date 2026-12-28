<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['title', 'description', 'category', 'project_url', 'image'];

    protected $appends = ['cover_url'];

    // Use a design in Vue if the original screenshot has not been copied yet.
    public function getCoverUrlAttribute(): ?string
    {
        return $this->image && is_file(public_path('images/'.$this->image))
            ? '/images/'.rawurlencode($this->image)
            : null;
    }
}
