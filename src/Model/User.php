<?php
namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password'];
    public $timestamps = true;

    public function roleUsers()
    {
        return $this->hasMany(RoleUser::class, 'user_id');
    }

    public function roles()
    {
        // relasi tidak langsung, lewat RoleUser
        return $this->hasManyThrough(
            Role::class,
            RoleUser::class,
            'user_id',  // foreign key di role_user
            'id',       // foreign key di roles
            'id',       // local key di users
            'role_id'   // local key di role_user
        );
    }
}
