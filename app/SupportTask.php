<?php
namespace App;
use Eloquent;

class SupportTask extends Eloquent {

	protected $fillable = [
							'title',
                            'user_id',
                            'client_id',
                            'start_date',
                            'description',
						  ];
	protected $primaryKey = 'id';
	protected $table = 'support_task';

    public function user()
    {
        return $this->belongsTo('App\User');
    }
    public function taskClient(){
        return $this->belongsTo('App\CustomClient', 'client_id');
    }
    public function timeEntries(){
        return $this->hasMany('App\SupportTimeEntries','task_id');
    }              
    public function getTaskWithClientCategoryAttribute(){
        return ucfirst($this->title).' - '.ucfirst($this->TaskCategory->name).' ('.ucfirst($this->TaskClient->full_name_with_company).')';
    }
    
    public function getTaskWithClientSubclientAttribute(){
        return ucfirst($this->title).' - '.ucfirst($this->TaskSubClient->name).' - '.ucfirst($this->TaskClient->full_name_with_company).' / '.ucfirst($this->TaskCategory->name).' PED:-'.date("d-M-Y", strtotime($this->period_end_date)). ' - ' .$this->TaskStatus->name;
    }
}
