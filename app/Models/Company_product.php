<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;
use App\Models\Company;



class Company_product extends BaseMongoModel
{
    use HasFactory;
    protected $connection = 'mongodb';
    protected $table = 'company_products';

    protected $fillable = [
        'company_id',
        'name',
        'brand',
        'description',
        'productSijil',
        'sijil',
        'productImg'
    ];

    protected $hidden = [
        'company_id',
        'updated_at',
    ];


    public function company(){
        return $this->belongsTo(Company::class, 'company_id', '_id');

    }
}
