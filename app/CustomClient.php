<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Zizaco\Entrust\Traits\EntrustUserTrait;
use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
 
class CustomClient extends Model implements
AuthenticatableContract,
AuthorizableContract,
CanResetPasswordContract
{
  use Authenticatable, Authorizable, CanResetPassword;
  use Notifiable;

  public $table='client_users';
  public $primaryKey='id';

  const CREATED_AT='created_at';
  const UPDATED_AT='updated_at';

  protected $hidden = [
    'password', 'remember_token',
  ];
  /*protected $fillable = [
    'username',
    'email',
    'password'
  ];*/
  protected $fillable = [
    'username',
    'email',
    'password',
    'activation_token',
    'status',
    'provider',
    'provider_unique_id',
    'is_hidden',
    'last_login',
    'last_login_ip',
    'last_login_now',
    'last_login_ip_now'
  ];
  
  public function userAssignClient()
  {
   return $this->belongsToMany('App\User','client_user','user_id','client_id');
  }
  
  public function clientAssignUser()
  {
   return $this->belongsToMany('App\User','client_user','client_id','user_id');
  }
  
  public function clientprofile()
  {
      return $this->hasOne('App\ClientProfile','client_user_id');
  }

  public function getCompanyTitleAttribute(){
    return $this->ClientProfile->title;
  } 
  public function getFullNameAttribute(){
    return $this->ClientProfile->first_name.' '.$this->ClientProfile->last_name;
  }

  public function getFullNameWithCompanyAttribute(){
    return $this->ClientProfile->first_name.' '.$this->ClientProfile->last_name.' ('.$this->ClientProfile->title.')';
  } 

  public function task()
  {
      return $this->hasMany('App\Task');
  }

  public function subclient()
  {
      return $this->hasMany('App\SubClient');
  }

  public function getFullNameWithCompanyManagerAttribute(){
      return ucfirst($this->ClientProfile->first_name).' '.ucfirst($this->ClientProfile->last_name).' ('.$this->ClientProfile->title.' - '.$this->ClientProfile->Manager->full_name.')';
  }

  public function getCompanyWithNameAttribute(){
    return $this->ClientProfile->title;
}

}
