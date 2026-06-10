<?php
namespace App;
use Eloquent;

class TaxTaskNote extends Eloquent {

    protected $fillable = [
                            'note',
                            'user_id',
                            'tax_task_id'
                        ];
    protected $primaryKey = 'id';
    protected $table = 'tax_task_notes';

    public function task()
    {
        return $this->belongsTo('App\TaxTask');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }
}
