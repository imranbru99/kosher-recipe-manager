<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KosherRecipe extends Model
{
    protected $table = 'kosher_recipes';

    protected $fillable = ['recipe_name', 'category', 'serves', 'passover', 'hechsher_note', 'last_made', 'method'];

    protected $casts = ['passover' => 'boolean', 'last_made' => 'date'];
}
