<?php
namespace App;
use Eloquent;

class TimeEntries extends Eloquent {

	protected $fillable = [
							'task_id',
							'user_id',
                            'hour',
                            'actual_hour',
                            'submit_date',
                            'task_status',
                            'final_submit_date',
                            'is_submited',
                            'is_pause'
						];
	protected $primaryKey = 'id';
	protected $table = 'time_entries';

	public function task()
    {
        return $this->belongsTo('App\Task');
    }
   
	public function timeEntriesTransactions()
    {
        return $this->hasMany('App\TimeEntriesTransactions','time_entries_id','id');
    }

    public function userProfileDetail(){
    	return $this->belongsTo('App\Profile','user_id','user_id');
    }

    public function userAdded(){
    	return $this->belongsTo('App\User','user_id');
    }
}
