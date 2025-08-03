<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Modules\Unit\Entities\Institute;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    use HasApiTokens;

    protected $table = "users";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'password',
        'role_id',
        'profile_pic',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the record from roles table associated with the user.
    */
    public function role()
    {
        return $this->belongsTo('App\Models\RolesModel');
    }

    /**
    * Get the group record associated with the user.
    */
    public function groupModel()
    {
        return $this->hasOne('Modules\Group\Entities\GroupModel');
    }

    /**
    * Get the unit record associated with the user.
    */
    public function unitModel()
    {
        return $this->hasOne('Modules\Unit\Entities\UnitModel');
    }
    /**
    * Get the unit record associated with the comment.
    */
    public function commentModel()
    {
        return $this->hasOne('Modules\Certificate\Entities\Certificate');
    }

    public function instituteAno() 
    {
        return $this->belongsTo(Institute::class,'id','ano_user_id');
    }

    public function institutePi() 
    {
        return $this->belongsTo(Institute::class,'id','pi_user_id');
    }
}
