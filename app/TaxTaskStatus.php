<?php
namespace App;
use Eloquent;

class TaxTaskStatus extends Eloquent {

	protected $fillable = [
							'name',
							'color',
							'is_last'
						];
	protected $primaryKey = 'id';
	protected $table = 'tax_task_status';
}
