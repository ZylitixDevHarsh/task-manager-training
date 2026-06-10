<?php
namespace App;
use Eloquent;

class SupporterTask extends Eloquent {

	protected $fillable = [
							'task_id',
							'user_id',
						];
	protected $primaryKey = 'id';
	protected $table = 'tax_task_support';

	public function task()
    {
        return $this->belongsTo('App\TaxTask');
    }

    public function supporterUser(){
    	return $this->belongsTo('App\User','user_id');
    }
}
