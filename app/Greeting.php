<?php

namespace App;

use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;

class Greeting extends NeoEloquent
{
    protected $label='Greeting';
    protected $fillable=['greeting','usage'];
    public function email(){
        return $this->hasMany('App\Email', 'HASGREETING');
    }
}
