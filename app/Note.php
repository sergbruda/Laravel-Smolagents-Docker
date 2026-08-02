<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;
use Mews\Purifier\Facades\Purifier;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Note extends Model
{
    use SoftDeletes, Searchable, LogsActivity;
    use Illuminate\Database\Eloquent\Relations\MorphToMany;

    // ВСЕГДА подгружать категорию (чтобы не было N+1 запросов на главной)
    protected $with = ['category'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "Заметка была " . match($eventName) {
                'created' => 'создана',
                'updated' => 'обновлена',
                'deleted' => 'удалена'
            });
    }

    protected $fillable = [
        'title', 'content', 'category_id', 'user_id', 'status', 'order'
    ];

    protected $casts = [
        'category_id' => 'integer',
        'order' => 'integer',
    ];

    public function setCategoryIdAttribute($value)
    {
        $this->attributes['category_id'] = $value === '' ? null : $value;
    }

    public function setContentAttribute($value)
    {
        $this->attributes['content'] = Purifier::clean($value);
    }
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
// //     protected static function booted()
// //     {
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
use Spatie\Activitylog\LogOptions;

class Note extends Model
{
    use SoftDeletes, Searchable, LogsActivity;
    use Illuminate\Database\Eloquent\Relations\MorphToMany;

    // ВСЕГДА подгружать категорию (чтобы не было N+1 запросов на главной)
    protected $with = ['category'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "Заметка была " . match($eventName) {
                'created' => 'создана',
                'updated' => 'обновлена',
                'deleted' => 'удалена'
            });
    }

    protected $fillable = [
        'title', 'content', 'category_id', 'user_id', 'status', 'order'
    ];

    protected $casts = [
        'category_id' => 'integer',
        'order' => 'integer',
    ];

    public function setCategoryIdAttribute($value)
    {
        $this->attributes['category_id'] = $value === '' ? null : $value;
    }

    public function setContentAttribute($value)
    {
        $this->attributes['content'] = Purifier::clean($value);
    }
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
// //     protected static function booted()
// //     {
// //         static::addGlobalScope('order', 'status', function (\Illuminate\Database\Eloquent\Builder $query) {
// //             $query->orderBy('order');
// //         });
// //     }
// 
//     public function user()
//     {
//         return $this->belongsTo(User::class);
//     }

    // ВОТ ОНА — ПОТЕРЯННАЯ СВЯЗЬ С КАТЕГОРИЕЙ!
    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class);
    }

    // --- MEILISEARCH ИНДЕКСАЦИЯ ---
    public function toSearchableArray()
    {
        return [
            'title' => $this->title,
            // Очищаем HTML теги перед отправкой в поисковый индекс
            'content' => strip_tags($this->content), 
            'user_id' => $this->user_id, // Обязательно для фильтрации
        ];
    }
}
