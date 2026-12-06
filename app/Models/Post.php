<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\File;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descripcion',
        'imagen',
        'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comentarios()
    {
        return $this->hasMany(Comentario::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function scopeFromVisibleUsers(Builder $query): Builder
    {
        return $query->whereHas('user', fn (Builder $query) => $query->visible());
    }

    public function checkLike(User $user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function savedBy()
    {
        return $this->belongsToMany(User::class, 'saved_posts')->withTimestamps();
    }

    public function isSavedBy(User $user): bool
    {
        return $this->savedBy()->whereKey($user->getKey())->exists();
    }

    public function getThumbnailUrlAttribute(): string
    {
        $thumbnail = 'uploads/thumbs/'.$this->imagen;

        return asset(File::exists(public_path($thumbnail)) ? $thumbnail : 'uploads/'.$this->imagen);
    }
}
