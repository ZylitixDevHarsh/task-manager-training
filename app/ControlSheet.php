<?php
namespace App;
use Eloquent;

class ControlSheet extends Eloquent {

	protected $fillable = [
							'task_id',
						];
	//protected $primaryKey = 'id';
	protected $table = 'view_control_sheet';


}
