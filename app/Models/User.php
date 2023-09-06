<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Course;
use App\Models\Department;
use App\Models\Role;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'firstName',
        'middleName',
        'lastName',
        'suffix',
        'idNum',
        'password',
        'gender',
        'email',
        'yrlvl',
        'department_name',
        'course_name',
        'role',
        'position',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_name', 'id', 'courseName');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_name', 'id');
    }

    public function yrlvl()
    {
        return $this->belongTo(Yrlvl::class);

    }
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'studentId', 'idnum', );
    }
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
    public function fines()
    {
        return $this->hasMany(Fine::class, 'studentId');
    }
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

 

}