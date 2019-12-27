<?php

namespace App;

use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;
class Apology extends NeoEloquent
{
    protected $label='Apology';
    protected $fillable=['apology',
        'usage'];
    public function email(){
        return $this->hasMany('App\Email', 'HASAPOLOGY');
    }
}
