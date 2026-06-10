<?php

namespace App;
use Eloquent;


class ClientEscalations extends Eloquent
{    
	protected $fillable = [
        'territory',
        'domain',
        'engagement',
        'poc',
        'client_id',
        
        'date_recieced',
        'reason',
        'comments',
        'ug_comments',
        'feedback_description',
        'management_comment',
        'status',
    ];
    protected $primaryKey = 'id';
    protected $table = 'client_escalations';

    public function EscalationsClient(){
        return $this->belongsTo('App\CustomClient', 'client_id');
    }

    public function EscalationsPoc()
    {
        return $this->belongsTo('App\User','poc','id');
    }

    public function client_esclation()
    {
         return $this->belongsToMany('App\User','client_esclation_user','client_escalations_id','user_id');
    }
    
  
}
?>