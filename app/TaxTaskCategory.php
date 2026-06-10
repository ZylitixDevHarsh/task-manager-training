<?php
namespace App;
use Eloquent;

class TaxTaskCategory extends Eloquent {

	protected $fillable = [
							'name',
							'type',
							'description'
						];
	protected $primaryKey = 'id';
	protected $table = 'tax_task_categories';
}
