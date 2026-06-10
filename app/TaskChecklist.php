<?php
namespace App;
use Eloquent;

class TaskChecklist extends Eloquent {

	protected $fillable = [
							'title',
                            'task_list_id',
							'stage_type'
						];
	protected $primaryKey = 'id';
	protected $table = 'task_checklists';

}
