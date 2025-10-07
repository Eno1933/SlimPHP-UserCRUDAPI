<?php
namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $fillable = ['name'];
    public $timestamps = true;

    public function roleUsers()
    {
        return $this->hasMany(RoleUser::class, 'role_id');
    }

    public function users()
    {
        // relasi tidak langsung, lewat RoleUser
        return $this->hasManyThrough(
            User::class,
            RoleUser::class,
            'role_id',  // foreign key di role_user
            'id',       // foreign key di users
            'id',       // local key di roles
            'user_id'   // local key di role_user
        );
    }
}
