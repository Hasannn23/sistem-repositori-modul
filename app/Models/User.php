<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'nim',
        'nidn',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the department to which this user belongs.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the classes taught by this user (dosen).
     */
    public function courseClasses(): HasMany
    {
        return $this->hasMany(CourseClass::class, 'dosen_id');
    }

    /**
     * Get the modules authored/submitted by this user (dosen).
     *
     * @return HasMany<Module, $this>
     */
    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'author_id');
    }

    /**
     * Get the modules reviewed by this user (kajur).
     */
    public function reviewedModules(): HasMany
    {
        return $this->hasMany(Module::class, 'kajur_id');
    }

    /**
     * Get the classes that this user (student) has joined.
     *
     * @return BelongsToMany<CourseClass, $this>
     */
    public function joinedClasses(): BelongsToMany
    {
        return $this->belongsToMany(CourseClass::class, 'course_class_user')->withTimestamps();
    }

    /**
     * FLOW-01: Check whether this user belongs to the given department ID (fail-closed).
     */
    public function belongsToDepartment(?int $departmentId): bool
    {
        return $this->department_id !== null
            && $departmentId !== null
            && (int) $this->department_id === (int) $departmentId;
    }

    /**
     * Check whether this student belongs to the module's department and is enrolled in a matching class.
     */
    public function isEnrolledForModule(Module $module): bool
    {
        if ($module->status !== 'approved') {
            return false;
        }

        if (! $this->belongsToDepartment($module->resolvedDepartmentId())) {
            return false;
        }

        $departmentId = (int) $this->department_id;

        return $this->joinedClasses()
            ->where(function ($deptQuery) use ($departmentId) {
                $deptQuery->whereHas('course', fn ($cq) => $cq->where('department_id', $departmentId))
                    ->orWhere(function ($fallback) use ($departmentId) {
                        $fallback->whereNull('course_classes.course_id')
                            ->whereHas('dosen', fn ($dq) => $dq->where('department_id', $departmentId));
                    });
            })
            ->where(function ($query) use ($module) {
                $hasCondition = false;

                if ($module->course_class_id) {
                    $query->where('course_classes.id', $module->course_class_id);
                    $hasCondition = true;
                }

                if ($module->is_master && $module->course_id) {
                    if ($hasCondition) {
                        $query->orWhere('course_classes.course_id', $module->course_id);
                    } else {
                        $query->where('course_classes.course_id', $module->course_id);
                        $hasCondition = true;
                    }
                }

                if (! $hasCondition) {
                    $query->whereRaw('1 = 0');
                }
            })
            ->exists();
    }

    /**
     * Get the user's initials.
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
}
