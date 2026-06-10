<?php
namespace App;
use Eloquent;

class TaskFrequency extends Eloquent {

	protected $fillable = [
							'name',
						];
	protected $primaryKey = 'id';
	protected $table = 'task_frequency';

	public function user()
    {
        return $this->belongsTo('App\User', 'user_id');
    }
}

