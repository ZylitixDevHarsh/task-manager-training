<?php
namespace App;
use Eloquent;

class AccSupporterTask extends Eloquent {

	protected $fillable = [
							'task_id',
							'user_id',
						];
	protected $primaryKey = 'id';
	protected $table = 'acc_supporter';

	public function task()
    {
        return $this->belongsTo('App\Task');
    }

    public function supporterUser(){
    	return $this->belongsTo('App\User','user_id');
    }
}
