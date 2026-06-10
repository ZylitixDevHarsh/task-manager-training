<?php
namespace App;
use Eloquent;

class TaxSubTaskRating extends Eloquent {

	protected $fillable = [
							'tax_sub_task_id',
							'user_id',
                            'rating',
                            'comment'
						];
	protected $primaryKey = 'id';
	protected $table = 'tax_sub_task_ratings';

	protected function subTask()
    {
        return $this->belongsTo('App\TaxSubTask','tax_sub_task_id');
    }

	protected function user()
    {
        return $this->belongsTo('App\User');
    }
}
