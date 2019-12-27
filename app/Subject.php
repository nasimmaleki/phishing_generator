<?php

namespace App;


use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;

class Subject extends NeoEloquent
{
    protected $label='Subject';
    protected $fillable=['subject','usage'];
    public function email(){
        return $this->hasMany('App\Email', 'HASSUBJECT');
    }
}
