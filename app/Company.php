<?php

namespace App;

//use Illuminate\Database\Eloquent\Model;
use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;
class Company extends NeoEloquent
{
    protected $label='Company';
    protected $fillable=['company_name'];

    public function companytype()
    {
        return $this->belongsTo('App\CompanyType', 'COMPANYTYPE');
    }

    public function topics()
    {
        return $this->hasMany('App\Topic', 'TOPIC');
    }

    public function emails(){
        return $this->hasMany('App\Email', 'HASCOMPANY');
    }
}
