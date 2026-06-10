<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\TimeEntries;
use App\TimeEntriesTransactions;
use Carbon\Carbon;
use DB;

class CronjobController extends Controller
{

    public function __construct()
    {
        $this->middleware('guest', ['except' => 'logout']);
    }

    public function index(){
        $this->stopAutoTaskTimerT();
    }
    public function sentmail(){
        
        $body = '<p>This P tag mailing</p>';
        \Mail::send('emails.email', compact('body'), function($message){
            $message->to('jatin.dhorajiya@unisonglobus.com')->cc('noreply@initor-global.co.uk')->subject('Testing Initor Mailing');
        });
        dd('123');
    }
    
    protected function stopAutoTaskTimer(){
        
        $timerRuns = TimeEntries::where([
			['final_submit_date', '=', null],
			['is_submited', '=', 0]
            ])->where(function($q) {
                $q->where('is_pause', null)
                  ->orWhere('is_pause', 0);
            })->whereDate('submit_date', '<', \DB::raw('curdate()'))->get();
        
        if(count($timerRuns)){
            foreach($timerRuns as $r){
                $timeTransactions =  TimeEntriesTransactions::where([
                    ['end_date', '=', null],
                    ['time_entries_id', '=', $r->id]
                ])->whereDate('submit_date','<', \DB::raw('curdate()'))->get();
                foreach($timeTransactions as $t){
                    $finishTime = date('Y-m-d 22:30:00',strtotime($t->submit_date));
                    $finishTime = Carbon::parse($finishTime);
                    $startTime = Carbon::parse($t->submit_date);
                    $totalDuration = $finishTime->diffInSeconds($startTime);
                    $pausehour = $totalDuration / 3600;
                    $pausehour = round($pausehour, 2);
                    $t->hour = $pausehour;
                    $t->end_date = $finishTime; 
                    $t->updated_at = Carbon::now();
                    $t->save();
                    $r->hour = $r->hour + $pausehour;
                }
                $r->is_pause = 1;
                $r->is_submited = 0;
                $r->final_submit_date = Carbon::now();
                $r->save();
            }
        }    
        dd(count($timerRuns));    
    }
    
    public function stopAutoTaskTimerT(){
    
        $timeTransactions =  DB::table('time_entries_transactions')->where(function($q) {
            $q->where('end_date', null)
              ->orWhere('end_date', '');
        })->whereDate('submit_date','<', \DB::raw('curdate()'))->get();
        foreach($timeTransactions as $t){
            $finishTime = date('Y-m-d 23:30:00',strtotime($t->submit_date));
            $finishTime = Carbon::parse($finishTime);
            $startTime = Carbon::parse($t->submit_date);
            $totalDuration = $finishTime->diffInSeconds($startTime);
            $pausehour = $totalDuration / 3600;
            $pausehour = round($pausehour, 2);
            $t->hour = $pausehour;
            $t->end_date = $finishTime; 
            $tupdated_at = Carbon::now();
            DB::table('time_entries_transactions')
                 ->where('id',$t->id)
                 ->update(['hour' => $pausehour, 'end_date'=>$finishTime, 'updated_at'=>$tupdated_at]);
            
            $timerRun = DB::table('time_entries')
                 ->where('id',$t->time_entries_id)
                 ->first();

            $timerRunhour = $timerRun->hour + $pausehour;
            $timerRunactual_hour = $timerRun->actual_hour + $pausehour;
            $timerRunis_pause = null;
            $timerRunis_submited = 1;
            $timerRunfinal_submit_date = $finishTime;
            DB::table('time_entries')
                 ->where('id',$timerRun->id)
                 ->update(['actual_hour'=>$timerRunactual_hour, 'hour'=>$timerRunhour,  'is_pause' =>'null', 'is_submited'=>'1', 'final_submit_date'=>date("d-m-Y h:i:s")]);
        }     
        dd(count($timeTransactions));
       /* $timeTransactions =  TimeEntriesTransactions::where(function($q) {
            $q->where('end_date', null)
              ->orWhere('end_date', '');
        })->whereDate('submit_date','<', \DB::raw('curdate()'))->get();
        foreach($timeTransactions as $t){
            $finishTime = date('Y-m-d 23:30:00',strtotime($t->submit_date));
            $finishTime = Carbon::parse($finishTime);
            $startTime = Carbon::parse($t->submit_date);
            $totalDuration = $finishTime->diffInSeconds($startTime);
            $pausehour = $totalDuration / 3600;
            $pausehour = round($pausehour, 2);
            $t->hour = $pausehour;
            $t->end_date = $finishTime; 
            $t->updated_at = Carbon::now();
            $t->save();
            $timerRun = TimeEntries::where([
                ['id', $t->time_entries_id]
                ])->first();
            $timerRun->hour = $timerRun->hour + $pausehour;
            $timerRun->actual_hour = $timerRun->actual_hour + $pausehour;
            $timerRun->is_pause = null;
            $timerRun->is_submited = 1;
            $timerRun->final_submit_date = $finishTime;
            $timerRun->updated_at = Carbon::now();
            $timerRun->save();
        }
        
        dd(count($timeTransactions)); */
        exit;
    }
    public function testing(){
        \App\Testing::create(['name' => 'crojob','description' => 'activity_updated']);
        echo true;
        exit;
    }
}