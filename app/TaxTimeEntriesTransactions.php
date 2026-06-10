<?php
namespace App;
use Eloquent;

class TaxTimeEntriesTransactions extends Eloquent {

	protected $fillable = [
							'time_entries_id',
                            'hour',
                            'submit_date',
                            'end_date'
						];
	protected $primaryKey = 'id';
	protected $table = 'tax_time_entries_transactions';

	public function timeEntries()
    {
        return $this->belongsTo('App\TaxTimeEntries','id', 'time_entries_id');
    }
   
}
