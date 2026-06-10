<?php
namespace App;
use Eloquent;

class SupportTimeEntries extends Eloquent {

	protected $fillable = [
							'task_id',
							'user_id',
                            'hour',
                            'actual_hour',
                            'submit_date',
                            'final_submit_date',
                            'is_submited',
						];
	protected $primaryKey = 'id';
	protected $table = 'support_time_entries';

	public function task()
    {
        return $this->belongsTo('App\SupportTask');
    }
   
	public function timeEntriesTransactions()
    {
        return $this->hasMany('App\SupportTimeEntriesTransactions','time_entries_id','id');
    }

    public function userProfileDetail(){
    	return $this->belongsTo('App\Profile','user_id','user_id');
    }

    public function userAdded(){
    	return $this->belongsTo('App\User','user_id');
    }
}
