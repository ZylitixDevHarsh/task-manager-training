<?php
namespace App;
use Eloquent;

class TaskList extends Eloquent {

	protected $fillable = [
							'name',
							'description'
						];
	protected $primaryKey = 'id';
	protected $table = 'task_list';
}
