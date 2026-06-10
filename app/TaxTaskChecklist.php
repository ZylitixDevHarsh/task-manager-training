<?php
namespace App;
use Eloquent;

class TaxTaskChecklist extends Eloquent {

	protected $fillable = [
							'title',
                            'stage_type',
                            'tax_type'
						];
	protected $primaryKey = 'id';
	protected $table = 'tax_task_checklists';
}
