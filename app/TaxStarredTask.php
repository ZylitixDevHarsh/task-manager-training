<?php
namespace App;
use Eloquent;

class TaxStarredTask extends Eloquent {

	protected $fillable = [
							'task_id',
							'user_id'
						];
	protected $primaryKey = 'id';
	protected $table = 'tax_starred_tasks';
    public $timestamps = false;

	public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function task()
    {
        return $this->belongsTo('App\TaxTask', 'task_id');
    }
}
