<?php

namespace App;
use Eloquent;

class TeamUser extends Eloquent {
 
	protected $fillable = [
							'user_id',
							'team_leader_id'
						];
	protected $primaryKey = 'id';
	protected $table = 'team_user';
	
	public function user()
    {
        return $this->belongsToMany('App\User','team_user','user_id','team_leader_id');
    }
	public function profile()
    {
        return $this->hasOne('App\Profile');
    }
	public function getFullNameAttribute(){
        return $this->Profile->first_name.' '.$this->Profile->last_name;
    }
    
}
