<?php
namespace App;
use Eloquent;

class TaskPriority extends Eloquent {

	protected $fillable = [
							'name',
							'color',
							'description'
						];
	protected $primaryKey = 'id';
	protected $table = 'task_priorities';
}
