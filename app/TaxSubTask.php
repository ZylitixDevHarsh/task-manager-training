<?php
namespace App;
use Eloquent;

class TaxSubTask extends Eloquent {

	protected $fillable = [
							'tax_task_id',
							'title',
                            'description'
						];
	protected $primaryKey = 'id';
	protected $table = 'tax_sub_tasks';

	public function task()
    {
        return $this->belongsTo('App\TaxTask');
    }

	public function subTaskRating()
    {
        return $this->hasMany('App\TaxSubTaskRating');
    }

    public function userAdded(){
    	return $this->belongsTo('App\User','user_id');
    }
}
