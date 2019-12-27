<?php

namespace App;

//use Illuminate\Database\Eloquent\Model;
use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;
class AttackType extends NeoEloquent
{
    protected $label='Attack_Type';
    protected $fillable=['attack_type'];
    public function emails(){
        return $this->hasMany('App\Email', 'HASATTACKTYPE');
    }
}
