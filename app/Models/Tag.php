<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'color'];

    // Тег может принадлежать многим сущностям (Заметкам, Задачам)
    public function notes()
    {
        return $this->morphedByMany(Note::class, 'taggable');
    }
}
