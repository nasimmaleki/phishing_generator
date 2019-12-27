<?php

namespace App;

//use Illuminate\Database\Eloquent\Model;
use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;

class Email extends NeoEloquent
{
    protected $label = 'Email';
    protected $fillable = ['full_name'];
    public function company(){
        return $this->belongsTo('App\Company','HASCOMPANY');
    }
    public function topic(){
        return $this->belongsTo('\App\Topic','HASTOPIC');
    }
    public function attacktype(){
        return $this->belongsTo('\App\AttackType','HASATTACK');
    }
    public function subject(){
        return $this->belongsTo('App\Subject', 'HASSUBJECT');
    }

    public function apology(){
        return $this->belongsTo('App\Apology', 'HASAPOLOGY');
    }

    public function greeting(){
        return $this->belongsTo('App\Greeting', 'HASGREETING');
    }

    public function problem(){
        return $this->belongsTo('App\Problem', 'HASPROBLEM');
    }

    public function solution(){
        return $this->belongsTo('App\Solution', 'HASSOLUTION');
    }
    public function linkindicator(){
        return $this->belongsTo('App\Linkindicator', 'HASLINKINDICATOR');
    }

    public function note(){
        return $this->belongsTo('App\Note', 'HASNOTE');
    }
    public function signature(){
        return $this->belongsTo('App\Signature', 'HASSIGNATURE');
    }
}
