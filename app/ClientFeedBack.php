<?php

namespace App;
use Eloquent;


class ClientFeedBack extends Eloquent
{    
	protected $fillable = [
        'client_id',
        'user_id',
        'feedback_taken_by',
        'feed_back_type',
        'feed_back_period_start',
        'feed_back_period_end',
        'feedback_date',
        'feedback_mode',
        'feedback_department',
        'feedback',
        'feedback_description',
        'client_response',
        'followup_date01',
        'followup_date02'
    ];
    protected $primaryKey = 'id';
    protected $table = 'client_feedback';

    public function FeedbackClient(){
        return $this->belongsTo('App\CustomClient', 'client_id');
    }
    public function FeedbackUser()
    {
        return $this->belongsTo('App\User','user_id','id');
    }
    public function FeedbackTakenBy()
    {
        return $this->belongsTo('App\User','feedback_taken_by','id');
    }
}
?>