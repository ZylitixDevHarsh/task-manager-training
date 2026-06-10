<?php
namespace App;
use Eloquent;

class TaskRecurring extends Eloquent {

	protected $fillable = [
							'task_title',
                            'task_frequency_id',
                            'origin_task_id',
                            'last_task_id',
                            'last_task_id',
                            'client_id',
                            'subclient_id',
                            'user_id'
						];
	protected $primaryKey = 'id';
	protected $table = 'task_recurring';

    public function taskFrequency(){
        return $this->belongsTo('App\TaskFrequency', 'task_frequency_id');
    }

    public function taskClient(){
        return $this->belongsTo('App\CustomClient', 'client_id');
    }

    public function taskSubClient(){
        return $this->belongsTo('App\SubClient', 'subclient_id');
    }

    public function taskOrigin(){
        return $this->belongsTo('App\Task', 'origin_task_id');
    }

    public function taskLast(){
        return $this->belongsTo('App\Task', 'last_task_id');
    }

    public function userAdded(){
        return $this->belongsTo('App\User','user_id');
    }
}
