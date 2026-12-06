<?php

namespace App\Models;

use Database\Factories\ReportFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class Report extends Model
{
    /** @use HasFactory<ReportFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_DISMISSED = 'dismissed';

    public const STATUS_ACTIONED = 'actioned';

    public const REASON_SPAM = 'spam';

    public const REASON_HARASSMENT = 'harassment';

    public const REASON_INAPPROPRIATE = 'inappropriate';

    public const REASON_IMPERSONATION = 'impersonation';

    public const REASON_OTHER = 'other';

    /**
     * @var array<string, string>
     */
    public const REASONS = [
        self::REASON_SPAM => 'Spam o publicidad',
        self::REASON_HARASSMENT => 'Acoso o intimidación',
        self::REASON_INAPPROPRIATE => 'Contenido inapropiado',
        self::REASON_IMPERSONATION => 'Suplantación de identidad',
        self::REASON_OTHER => 'Otro',
    ];

    /**
     * @var array<string, class-string<Model>>
     */
    public const TYPES = [
        'post' => Post::class,
        'comment' => Comentario::class,
        'user' => User::class,
    ];

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_PENDING => 'Pendiente',
        self::STATUS_DISMISSED => 'Descartado',
        self::STATUS_ACTIONED => 'Resuelto',
    ];

    /**
     * @var array<string, string>
     */
    public const TYPE_LABELS = [
        'post' => 'Publicaciones',
        'comment' => 'Comentarios',
        'user' => 'Perfiles',
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'reporter_id',
        'reportable_id',
        'reportable_type',
        'reason',
        'details',
        'status',
        'reviewed_by_id',
        'reviewed_at',
        'resolution_note',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_id');
    }

    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function reasonLabel(): string
    {
        return self::REASONS[$this->reason] ?? $this->reason;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function typeKey(): ?string
    {
        $type = array_search($this->reportable_type, self::TYPES, true);

        return $type === false ? null : $type;
    }

    public function targetLabel(): string
    {
        return match (true) {
            $this->reportable instanceof Post => 'Publicación: '.Str::limit($this->reportable->titulo, 50),
            $this->reportable instanceof Comentario => 'Comentario: '.Str::limit($this->reportable->comentario, 50),
            $this->reportable instanceof User => 'Perfil: '.$this->reportable->username,
            default => 'Contenido eliminado',
        };
    }

    public function author(): ?User
    {
        return match (true) {
            $this->reportable instanceof Post,
            $this->reportable instanceof Comentario => $this->reportable->user,
            $this->reportable instanceof User => $this->reportable,
            default => null,
        };
    }
}
