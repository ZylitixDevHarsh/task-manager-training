<?php
namespace App;
use Eloquent;

class SupportTaskList extends Eloquent {

	protected $fillable = [
							'name',
							'description'
						];
	protected $primaryKey = 'id';
	protected $table = 'support_task_list';

}
