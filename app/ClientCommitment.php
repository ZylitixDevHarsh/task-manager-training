<?php
namespace App;
use Eloquent;

class ClientCommitment extends Eloquent
{
    public $table='client_commitment';
    public $primaryKey='id';

    protected $fillable = [
        'client_id',
        'year',
        'commited'
    ];

    public function customclient()
    {
        return $this->belongsTo('App\CustomClient', 'client_id');
    }
 
}
