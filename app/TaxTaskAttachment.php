<?php
namespace App;
use Eloquent;

class TaxTaskAttachment extends Eloquent {

	protected $fillable = [
							'title',
							'description',
							'tax_task_id',
							'user_id',
							'attachments'
						];
	protected $primaryKey = 'id';
	protected $table = 'tax_task_attachments';

	public function task()
    {
        return $this->belongsTo('App\TaxTask','tax_task_id');
    }

	public function userAdded()
    {
        return $this->belongsTo('App\User','user_id');
    }
}
