<?php

namespace Modules\ContractType\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\ContractType\Database\Factories\ContractTypeFactory;

class ContractType extends Model
{
    use Sluggable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'contract_type';
    protected $fillable = [
        'contract_type_name',
        'contract_type_slug',
        'description'
    ];

    public function sluggable(): array
    {
        return [
            'contract_type_slug' => [
                'source' => ['contract_type_slug']
            ]
        ];
    }

    public $timestamps = false;
}
