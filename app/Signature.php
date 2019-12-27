<?php

namespace App;

use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;

class Signature extends NeoEloquent
{
    protected $label='Signature';
    protected $fillable=['signature','usage'];
    public function email(){
        return $this->hasMany('App\Email', 'HASSIGNATURE');
    }
}
