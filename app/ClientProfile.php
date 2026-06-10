<?php
namespace App;
use Eloquent;

class ClientProfile extends Eloquent
{
    public $table='client_profiles';
    public $primaryKey='id';

    protected $fillable = [
        'first_name',
        'last_name',
        'title',
        'avatar',
        'work_phone',
        'work_phone_extension',
        'mobile',
        'sla_hours',
        'home',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'facebook',
        'linkedin',
        'twitter',
        'country_id',
        'territory_head_id',
        'zipcode'
    ];

    public function customclient()
    {
        return $this->belongsTo('App\CustomClient', 'client_user_id');
    }

    public function manager()
    {
        return $this->belongsTo('App\User', 'manager_id');
    }
    
}
