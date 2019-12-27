<?php

namespace App;

//use Illuminate\Database\Eloquent\Model;
use Vinelab\NeoEloquent\Eloquent\Model as NeoEloquent;
class Topic extends NeoEloquent
{
    protected $label='Topic';
    protected $fillable=['topic'];

    public function company()
    {
        return $this->belongsTo('App\Company', 'TOPIC');
    }
    public function emails()
    {
        return $this->hasMany('App\Email', 'HASTOPIC');
    }
}
