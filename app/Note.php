<?php

namespace App;

use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;

class Note extends NeoEloquent
{
    protected $label='Note';
    protected $fillable=['note','usage'];
    public function email(){
        return $this->hasMany('App\Email', 'HASNOTE');
    }
}
