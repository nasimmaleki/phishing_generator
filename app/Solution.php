<?php

namespace App;

use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;

class Solution extends NeoEloquent
{
    protected $label='Solution';
    protected $fillable=['solution','usage'];
    public function email(){
        return $this->hasMany('App\Email', 'HASSOLUTION');
    }
}
