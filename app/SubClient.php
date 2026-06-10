<?php
namespace App;
use Eloquent;

class SubClient extends Eloquent
{
    public $table='client_subclients';
    public $primaryKey='id';

    protected $fillable = [
        'name',
        'client_id',
        'status'
    ];

    public function customclient()
    {
        return $this->belongsTo('App\CustomClient', 'client_id');
    }
    
    public function task()
    {
        return $this->hasMany('App\Task');
    }
}
