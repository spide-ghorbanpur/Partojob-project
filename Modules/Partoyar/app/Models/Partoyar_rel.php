<?php

namespace Modules\Partoyar\Models;

use App\Models\User;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Resume\Models\Resume;

class Partoyar_rel extends Model
{

    protected $table = 'partoyar_rel';
    protected $fillable = ['user_id','partoyar_id'];
    /**
     * The attributes that are mass assignable.
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault(['first_name'=>'','last_name' => '']);
    }
    public function partoyar()
    {
        return $this->belongsTo(Partoyarjs::class);
    }

}
