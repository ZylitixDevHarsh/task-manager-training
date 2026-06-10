<?php
namespace App;
use Eloquent;

class TimeEntriesTransactions extends Eloquent {

	protected $fillable = [
							'time_entries_id',
                            'hour',
                            'submit_date',
                            'end_date'
						];
	protected $primaryKey = 'id';
	protected $table = 'time_entries_transactions';

	public function timeEntries()
    {
        return $this->belongsTo('App\TimeEntries','id', 'time_entries_id');
    }
   
}
