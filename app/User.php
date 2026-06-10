<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Zizaco\Entrust\Traits\EntrustUserTrait;

class User extends Authenticatable
{
    use Notifiable,EntrustUserTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'username', 'email', 'password','due_date'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function profile()
    {
        return $this->hasOne('App\Profile');
    }

    public function userLocation()
    {
        return $this->hasMany('App\UserLocation'); 
    }
    
    public function userClient()
    {
        return $this->belongsToMany('App\CustomClient','client_user','user_id','client_id');
    }
    public function clientUser()
    {
        return $this->belongsToMany('App\CustomClient','client_user','client_id','user_id');
    }
    
    public function task()
    {
        return $this->belongsToMany('App\Task','task_user','user_id','task_id')->withPivot('rating', 'comment','updated_at');
    }
     public function taxtask()
    {
        return $this->belongsToMany('App\TaxTask','tax_task_user','user_id','task_id')->withPivot('rating', 'comment','updated_at');
    }
    public function accountTaskUserReview()
    {
        return $this->belongsToMany('App\Task','account_task_user_review','user_id','task_id')->withPivot('rating', 'comment','updated_at','review_require','billed');
    }
    public function taxtaskuserreview()
    {
        return $this->belongsToMany('App\TaxTask','tax_task_user_review','user_id','task_id')->withPivot('rating', 'comment','updated_at');
    }
    public function userdocumenter()
    {
        return $this->belongsToMany('App\TaxTask','tax_task_documenter','user_id','task_id')->withPivot('rating', 'comment','updated_at');
    }

    public function team_user()
    {
        return $this->belongsToMany('App\User','team_user','user_id','team_leader_id');
    }
    
    public function clientEsclation()
    {
        return $this->belongsToMany('App\ClientEsclation','client_esclation_user','user_id','client_escalations_id');
    }
    public function routeNotificationForNexmo()
    {
        return $this->Profile->mobile;
    }

    public function getFullNameAttribute(){
        return $this->Profile->first_name.' '.$this->Profile->last_name;
    }

    public function getFullNameWithDesignationAttribute(){
        return ucfirst($this->Profile->first_name).' '.ucfirst($this->Profile->last_name).' ('.$this->Profile->Designation->name.' in '.ucfirst($this->Profile->Designation->Department->name).')';
    }

    public function getFullDesignationAttribute(){
        return $this->Profile->Designation->name.' in '.ucfirst($this->Profile->Designation->Department->name);
    }
}
