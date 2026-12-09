<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseClass extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'course_id',
        'dosen_id',
        'name',
        'referral_code',
        'academic_year',
        'semester',
    ];

    /**
     * Get the course (mata kuliah) to which this class belongs.
     *
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Get the dosen (lecturer) who manages this class.
     */
    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    /**
     * Get the modules associated with this course class.
     */
    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'course_class_id');
    }

    /**
     * Get the students enrolled in this course class.
     *
     * @return BelongsToMany<User, $this>
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_class_user')->withTimestamps();
    }

    /**
     * FLOW-01: Resolve the owning department ID of this class (course first, fallback to lecturer).
     */
    public function resolvedDepartmentId(): ?int
    {
        $departmentId = $this->course?->department_id ?? $this->dosen?->department_id;

        return $departmentId !== null ? (int) $departmentId : null;
    }
}
