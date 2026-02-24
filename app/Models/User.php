<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Company\Models\Company;
use Modules\Resume\Models\Resume;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'mobile',
        'password',
        'partoyar_rule',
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
        'mobile_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /*public function resume() {
        return $this->hasOne(Resume::class);
    }*/

    public function checkjobs($arr = [])
    {

        if (empty($arr) )
        {
            return true;
        }
        $list = [];
        foreach ( $this->resumes ?? []  as $resume)
        {
            foreach($resumes->job_group_tbl ?? [] as $item){
                $list[ ]  =  $item->id ;

            }
            
        }
      foreach ($arr as $item )
      {
         if(in_array($item, $list)){
            return true ;
         }
      }
      return false;
    }
    public function jobs()
{
    $list = [];

    foreach ($this->resumes ?? [] as $resume) {

        foreach ($resumes->job_group_tbl ?? [] as $item) {
            $list[] = $item->job_group_name;
        }
    }

    return $list;
}
     /*public function jobs()
    {
        $list = [];
        foreach ( $this->resumes->job_group_tbl as $key => $item)
        {
            $list[ $item->id]  =  $item->job_group_name ;
        }

        return $list;

     }*/
    public function resumes()
    {
        return $this->hasMany(Resume::class);
    }

    public function company()
    {
        return $this->hasOne(Company::class)->withDefault(['name'=>'','id'=>'0']);
    }

}
