<?php

namespace App;

use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;

class Problem extends NeoEloquent
{
    protected $label='Problem';
    protected $fillable=['problem','usage'];
    public function email(){
        return $this->hasMany('App\Email', 'HASPROBLEM');
    }
}

