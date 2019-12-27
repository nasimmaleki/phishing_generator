<?php

namespace App;
use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;

class Linkindicator extends NeoEloquent
{
    protected $label='Linkindicator';
    protected $fillable=['linkindicator', 'usage'];
    public function email(){
        return $this->hasMany('App\Email', 'HASLINKINDICATOR');
    }
}
