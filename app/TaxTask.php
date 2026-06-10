<?php
namespace App;
use Eloquent;

class TaxTask extends Eloquent {

	protected $fillable = [
							'title',
							'description',
							'start_date',
							'due_date',
                            'receive_date',
                            'task_category_id',
                            'task_priority_id',
                            'task_status_id',
                            'tags',
                            'status_cycle',
                            'taskYear',
                            'client_id',
                            'subclient_id',
                            'charge',
                            'task_frequency_id'
						];
	protected $primaryKey = 'id';
	protected $table = 'tax_tasks';

	public function taxuser()
    {
        return $this->belongsToMany('App\User','tax_task_user','task_id','user_id')->withPivot('rating', 'comment', 'updated_at');
    }

    public function user_review()
    {
         return $this->belongsToMany('App\User','tax_task_user_review','task_id','user_id')->withPivot('type','rating', 'comment', 'updated_at');
    }
    
    public function user_documenter()
    {
         return $this->belongsToMany('App\User','tax_task_documenter','task_id','user_id')->withPivot('rating', 'comment', 'updated_at');
    }
    
    public function user_support()
    {
         return $this->belongsToMany('App\User','tax_task_support','task_id','user_id');
    }
    
    public function supporterTask(){
        return $this->hasMany('App\SupporterTask','task_id');
    }

    public function starredTask(){
        return $this->hasMany('App\TaxStarredTask','task_id');
    }

	public function userAdded()
    {
        return $this->belongsTo('App\User','user_id');
    }

    public function userManager()
    {
        return $this->belongsTo('App\User','manager_id');
    }
    
    public function userTerritoryHead()
    {
        return $this->belongsTo('App\User','territory_head_id');
    }
    
	public function taskComment()
    {
        return $this->hasMany('App\TaxTaskComment');
    }

	public function taskNote()
    {
        return $this->hasMany('App\TaxTaskNote');
    }
    
	public function taskAttachment()
    {
        return $this->hasMany('App\TaxTaskAttachment');
    }

    public function subTask(){
        return $this->hasMany('App\TaxSubTask');
    }

    public function timeEntries(){
        return $this->hasMany('App\TaxTimeEntries','task_id');
    }

    public function taskCategory(){
        return $this->belongsTo('App\TaxTaskCategory');
    }

    public function taskClient(){
        return $this->belongsTo('App\CustomClient', 'client_id');
    }

    public function taskSubClient(){
        return $this->belongsTo('App\SubClient', 'subclient_id');
    }

    public function taskStatus(){
        return $this->belongsTo('App\TaxTaskStatus');
    }
    public function taskFrequency(){
        return $this->belongsTo('App\TaskFrequency');
    }
    public function taskPriority(){
        return $this->belongsTo('App\TaskPriority');
    }
    public function getTaskWithClientSubclientAttribute(){
        return ucfirst($this->TaskSubClient->name).' - '.ucfirst($this->TaskClient->full_name_with_company).' / '.ucfirst($this->TaskCategory->name) .' / '.$this->taskYear . ' / Due: '.showDate($this->due_date);
    }
}
