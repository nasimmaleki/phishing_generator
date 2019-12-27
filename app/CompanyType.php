<?php

namespace App;

//use Illuminate\Database\Eloquent\Model;
use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;
class CompanyType extends NeoEloquent
{
    protected $label='CompanyType';
    protected $fillable=['company_type'];

    public function company()
    {
        return $this->hasMany('App\Company', 'COMPANYTYPE');
    }

}
