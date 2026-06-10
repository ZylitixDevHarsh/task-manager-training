<?php
namespace App;
use Eloquent;

class Task extends Eloquent {

	protected $fillable = [
							'title',
							'description',
							'start_date',
							'due_date',
                            'receive_date',
                            'period_start_date',
                            'period_end_date',
                            'task_category_id',
                            'task_priority_id',
                            'task_status_id',
                            'tags',
                            'client_id',
                            'billed',
                            'subclient_id',
                            'task_frequency_id',
                            'wrkhours'
						];
	protected $primaryKey = 'id';
	protected $table = 'tasks';

	public function user()
    {
        return $this->belongsToMany('App\User','task_user','task_id','user_id')->withPivot('rating', 'comment','updated_at');
    }
    
    public function user_review()
    {
         return $this->belongsToMany('App\User','account_task_user_review','task_id','user_id')->withPivot('rating', 'comment','updated_at','review_require','billed');
    }

    public function starredTask(){
        return $this->hasMany('App\StarredTask','task_id');
    }

	public function userAdded()
    {
        return $this->belongsTo('App\User','user_id');
    }

	public function taskComment()
    {
        return $this->hasMany('App\TaskComment');
    }

	public function taskNote()
    {
        return $this->hasMany('App\TaskNote');
    }
    
	public function taskAttachment()
    {
        return $this->hasMany('App\TaskAttachment');
    }

    public function subTask(){
        return $this->hasMany('App\SubTask');
    }

    public function timeEntries(){
        return $this->hasMany('App\TimeEntries');
    }

    public function taskCategory(){
        return $this->belongsTo('App\TaskCategory');
    }

    public function taskClient(){
        return $this->belongsTo('App\CustomClient', 'client_id');
    }

    public function taskSubClient(){
        return $this->belongsTo('App\SubClient', 'subclient_id');
    }
    
    public function userManager()
    {
        return $this->belongsTo('App\User','user_id');
    }
    
    public function taskStatus(){
        return $this->belongsTo('App\TaskStatus');
    }
    
    public function user_support()
    {
         return $this->belongsToMany('App\User','acc_supporter','task_id','user_id');
    }
    public function supporterTask(){
        return $this->hasMany('App\AccSupporterTask','task_id');
    }
    
    public function taskFrequency(){
        return $this->belongsTo('App\TaskFrequency');
    }
    public function taskPriority(){
        return $this->belongsTo('App\TaskPriority');
    }

    public function getTaskWithClientCategoryAttribute(){
        return ucfirst($this->title).' - '.ucfirst($this->TaskCategory->name).' ('.ucfirst($this->TaskClient->full_name_with_company).')';
    }
    
    public function getTaskWithClientSubclientAttribute(){
        return ucfirst($this->title).' - '.ucfirst($this->TaskSubClient->name).' - '.ucfirst($this->TaskClient->full_name_with_company).' / '.ucfirst($this->TaskCategory->name).' PED:-'.date("d-M-Y", strtotime($this->period_end_date)). ' - ' .$this->TaskStatus->name;
    }
}
