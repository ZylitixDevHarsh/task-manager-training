<?php
namespace App;
use Eloquent;

class TaskStatus extends Eloquent {

	protected $fillable = [
							'name',
							'color',
							'is_last'
						];
	protected $primaryKey = 'id';
	protected $table = 'task_status';
}
