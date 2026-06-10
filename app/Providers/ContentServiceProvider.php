<?php

namespace App\Providers;
use Illuminate\Http\Request;  
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\TimeEntries;
use App\TimeEntriesTransactions;
use Entrust;
use Validator;

class ContentServiceProvider extends ServiceProvider
{
    
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        view()->composer('layouts.app', function($view) {
            if (Auth::check()) {
                $user_id= Auth::user()->id;
            }else {
                $user_id='';
            }
            $this->runningHomeTask = $this->getRunningSecondbyUser($user_id); 
            $this->assets = ['calendar','daterangepicker','timer','datatable','summernote','tags','slider','chartjs'];
            $view->with(['runningHomeTask' => $this->runningHomeTask,'assets_provider'=>$this->assets]);
        });
      
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
       
    }

     public static function getRunningSecondbyUser($user_id){

        $object = new \stdClass();
        $tt = new \stdClass();
        $time_entries = \App\TimeEntries::where([
			['user_id',$user_id],
			['is_submited',0],
			['final_submit_date',null],
			['is_pause',null],
			])->with('timeentriestransactions','task')->first();
        $object->department_type = 'account';           
        if(count($time_entries)==0)
        {
            $time_entries = \App\TaxTimeEntries::where([
                ['user_id',$user_id],
                ['is_submited',0],
                ['final_submit_date',null],
                ['is_pause',null],
                ])->with('timeentriestransactions','task')->first();
          $object->department_type = 'tax';       
        }
        $object->seconds = $time_entries;
        $object->ispause = 0;
        $tt->hour = 0;
        $object->task_name = '';
        $object->task_id = 0;
       
        if(count($time_entries)){
            foreach($time_entries->timeentriestransactions as $t){
                $tt->submitdate = $t->submit_date;
                $tt->hour = $tt->hour + $t->hour;
            }
            $task = $time_entries->task;
            
            if(isset($time_entries->is_pause) && $time_entries->is_pause==1){
                $object->seconds = $tt->hour * 60 * 60;
                $object->seconds = round($object->seconds, 2);
                $object->ispause = 1;
                $object->task_name = ($task) ? $task->task_with_client_subclient:'';
                $object->task_id = $time_entries->task_id;
               
            }else{
                $currentTime = Carbon::now();
                $startTime = Carbon::parse($tt->submitdate);
		        $object->seconds = $currentTime->diffInSeconds($startTime);
                $object->ispause = 0;
                $object->task_name = ($task) ? $task->task_with_client_subclient:'';
                $object->task_id = $time_entries->task_id;
                $object->startTime=$startTime;
                $object->currentTime=$currentTime;
                
            }
             
            
        }
        return $object;
    }
}
