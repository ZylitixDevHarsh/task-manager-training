<?php
namespace App;
use Eloquent;

class SupportTimeEntriesTransactions extends Eloquent {

	protected $fillable = [
							'time_entries_id',
                            'hour',
                            'submit_date',
                            'end_date'
						];
	protected $primaryKey = 'id';
	protected $table = 'support_time_entries_transactions';

	public function timeEntries()
    {
        return $this->belongsTo('App\SupportTimeEntries','id', 'time_entries_id');
    }
   
}
