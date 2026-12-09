<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sayembara extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sayembaras';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'brochure_path',
        'start_date',
        'end_date',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * Get the department organizing this sayembara.
     *
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the course related to this sayembara.
     *
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the proposed modules submitted for this sayembara.
     *
     * @return HasMany<Module, $this>
     */
    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'sayembara_id');
    }

    /**
     * Automatically close all open sayembaras whose end_date has passed (Asia/Jakarta date).
     */
    public static function closeExpired(): int
    {
        return static::query()
            ->where('status', 'open')
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', now()->toDateString())
            ->update([
                'status' => 'closed',
                'updated_at' => now(),
            ]);
    }

    /**
     * Determine whether this sayembara's deadline date has passed.
     */
    public function isExpired(): bool
    {
        return $this->end_date !== null
            && $this->end_date->toDateString() < now()->toDateString();
    }

    /**
     * Persist status as closed immediately if this sayembara is still open past its end_date.
     */
    public function syncExpirationStatus(): bool
    {
        if ($this->status === 'open' && $this->isExpired()) {
            $this->status = 'closed';
            $this->save();

            return true;
        }

        return false;
    }

    /**
     * Determine whether a Master Modul winner has already been selected for this sayembara.
     */
    public function hasMasterModule(): bool
    {
        if ($this->relationLoaded('modules')) {
            return $this->modules->contains(fn (Module $m) => (bool) $m->is_master);
        }

        return $this->modules()->where('is_master', true)->exists();
    }

    /**
     * Kajur may approve a submitted module while open, or after deadline auto-close if no winner is set yet.
     */
    public function canApproveMaster(): bool
    {
        if ($this->hasMasterModule()) {
            return false;
        }

        return $this->status === 'open' || $this->isExpired();
    }

    /**
     * Get the master module approved from this sayembara.
     */
    public function masterModule(): ?Module
    {
        return $this->modules()->where('is_master', true)->first();
    }

    /**
     * Get distinct lecturers who have submitted a module (non-draft) for this sayembara.
     *
     * @return \Illuminate\Support\Collection<int, User>
     */
    public function submittedParticipants()
    {
        if ($this->relationLoaded('modules')) {
            return $this->modules
                ->filter(fn (Module $m) => $m->status !== 'draft')
                ->map(fn (Module $m) => $m->authorUser)
                ->filter()
                ->unique('id')
                ->values();
        }

        return $this->modules()
            ->where('status', '!=', 'draft')
            ->with(['author', 'courseClass.dosen'])
            ->get()
            ->map(fn (Module $m) => $m->authorUser)
            ->filter()
            ->unique('id')
            ->values();
    }

    /**
     * Get distinct lecturers who submitted or drafted a module for this sayembara.
     *
     * @return \Illuminate\Support\Collection<int, User>
     */
    public function participants()
    {
        // If relation is already loaded, use collection to avoid extra queries
        if ($this->relationLoaded('modules')) {
            return $this->modules
                ->map(fn (Module $m) => $m->authorUser)
                ->filter()
                ->unique('id')
                ->values();
        }

        return $this->modules()
            ->with(['author', 'courseClass.dosen'])
            ->get()
            ->map(fn (Module $m) => $m->authorUser)
            ->filter()
            ->unique('id')
            ->values();
    }

    /**
     * Count distinct participants in this sayembara.
     */
    public function participantsCount(): int
    {
        if ($this->relationLoaded('modules')) {
            return $this->participants()->count();
        }

        // Direct query optimization if author_id is populated
        $directCount = $this->modules()->whereNotNull('author_id')->distinct('author_id')->count('author_id');
        if ($directCount > 0) {
            return $directCount;
        }

        return $this->participants()->count();
    }
}

