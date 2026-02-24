<?php

namespace Modules\Partoyar\Models;

use App\Models\User;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Resume\Models\Resume;

class Partoyarem extends Model
{
    use Sluggable;
    protected $table = 'partoyar_em';
    /**
     * The attributes that are mass assignable.
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault(['first_name'=>'','last_name' => '']);
    }
    protected $guarded = [];

    public $timestamps = true;


    public static function weeksday()
    {
        return
            [
                'sh' => 'شنبه',
                'yeksh' => 'یکشنبه',
                'dosh' => 'دوشنبه',
                'seshanbe' => 'سه شنبه',
                'cheharshanbe' => 'چهارشنبه',
                'panjshanbe' => 'پنجشنبه',
                'jome' => 'جمعه',
            ];

    }

    public function days()
    {
        $str =[];
        if($this->sh == 1){ $str[]='شنبه' ;}
        if($this->yeksh == 1){ $str[]='یکشنیه' ;}
        if($this->dosh == 1){ $str[]='دوشنبه' ;}
        if($this->seshanbe == 1){ $str[]='سه شنبه' ;}
        if($this->cheharshanbe == 1){ $str[]='چهارشنبه' ;}
        if($this->panjshanbe == 1){ $str[]='پنجشنبه' ;}
        if($this->jome == 1){ $str[]='جمعه' ;}

        return implode(' , ',$str);
    }
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

}
