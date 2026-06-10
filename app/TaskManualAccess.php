<?php
namespace App;
use Eloquent;

class TaskManualAccess extends Eloquent {

	protected $fillable = [
							'start_time',
							'end_time',
							'entries_start_date',
                            'entries_end_date',
							'user_id',
                            'added_by'
						];
	protected $primaryKey = 'id';
	protected $table = 'task_manual_access';

	
	public function userAdded()
    {
        return $this->belongsTo('App\User','added_by');
    }

    public function users()
    {
        return $this->belongsTo('App\User','user_id');
    }
}