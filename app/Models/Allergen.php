<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Allergen extends Model
{
    protected $fillable = ['name', 'description'];

    public function meals(): BelongsToMany
    {
        return $this->belongsToMany(Meal::class);
    }
}
