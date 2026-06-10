<?php
namespace App;
use Eloquent;

class TaxTaskComment extends Eloquent {

	protected $fillable = [
							'tax_task_id',
							'comment',
							'user_id'
						];
	protected $primaryKey = 'id';
	protected $table = 'tax_task_comments';

	public function task()
    {
        return $this->belongsTo('App\TaxTask','tax_task_id');
    }

	public function userAdded()
    {
        return $this->belongsTo('App\User','user_id');
    }
}
