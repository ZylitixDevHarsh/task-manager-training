<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Entrust;


class ImportExcelController extends Controller
{
    use BasicController;
    
    /***
     * Task Import methods with client name also
     * Csv to import in database 
     * import time
     * 
     */
    public function index(Request $request) {
        $this->validate($request, [
            'task_excel'  => 'required'
        ]);
        $csvFile = fopen($_FILES['task_excel']['tmp_name'], 'r');
        fgetcsv($csvFile);
        $getarray = array();
        $task_categories = \App\TaskCategory::all()->pluck('name','id')->all();
        $task_statuses = \App\TaskStatus::all()->pluck('name','id')->all();
        $clients = \App\CustomClient::all()->pluck('company_title','id')->all();
        $users = \App\Profile::all()->pluck('first_name','user_id')->all();
        $subClients = \App\SubClient::all()->pluck('name','id')->all();
        $lineArray = array();
        $line = 2;
        while(($getData = fgetcsv($csvFile, 10000, ",")) !== FALSE)
        {
            $cpaName = $getData[0];
            $cpaName = preg_replace('/[^A-Za-z0-9 ]/', '', $cpaName); // Removes special chars.
            $manager = $getData[1];
            $clientName = $getData[3];
            $clientName = preg_replace('/[^A-Za-z0-9 ]/', '', $clientName);
            $taxReturn = ($getData[5]) ?  $getData[5] : 'blank';
            $taxYear = $getData[6];
            $receivedDate = ($getData[7]) ? date('Y-m-d', strtotime($getData[7])) : date('Y-m-d');
            $status = $getData[8];
            
            $prepareName = ($getData[9]) ? $getData[9] : 'Preparer';
            $prepareDate = ($getData[7]) ? date('Y-m-d 15:00:00', strtotime($getData[10])) : date('Y-m-d');
            $prepareHour = $getData[11];
            if (is_numeric($prepareHour)) {$prepareHourtime = $prepareHour * 60;}else{$prepareHourtime = 5; $prepareHour=0.10;}
            $prepareDateEnd = date('Y-m-d H:i:s',strtotime('+'.$prepareHourtime.' minutes',strtotime($prepareDate)));

            $reviewName = ($getData[12]) ? $getData[12] : 'Preparer';
            $reviewDate = ($getData[13]) ? date('Y-m-d 15:00:00', strtotime($getData[13])) : date('Y-m-d');
            $reviewHour = $getData[14];
            if (is_numeric($reviewHour)) {$reviewHourtime = $reviewHour * 60;}else{$reviewHourtime = 5; $reviewHour=0.10;}
            $reviewDateEnd = date('Y-m-d H:i:s',strtotime('+'.$reviewHourtime.' minutes',strtotime($reviewDate)));

            $deliveryDateT = ($getData[15]) ? date('Y-m-d', strtotime($getData[15])) : '';

            $deliveryDate = ($getData[15] && $getData[15] != '04-01-1900' && $receivedDate < $deliveryDateT) ? date('Y-m-d', strtotime($getData[15])) : $this->addWorkingDays($receivedDate,3);
            //$sentDate = ($getData[16]) ? date('Y-m-d', strtotime($getData[16])) : '';
            $sentDate = ($getData[16] && $getData[16] != '04-01-1900') ? date('Y-m-d', strtotime($getData[16])) : 'NULL';
            if(array_search($manager,$users,true) && array_search($prepareName,$users,true) && array_search($reviewName,$users,true)){
                $manager_id = array_search($manager,$users,true);
                $prepare_id = array_search($prepareName,$users,true);
                $review_id = array_search($reviewName,$users,true);
                $status_cycle = 0;
                if(array_search($status,$task_statuses,true)){
                    $status_id = array_search($status,$task_statuses,true);
                }else{
                    $status_id = 1;
                }

                switch($status){
                    case 'Update 1':
                        $status_cycle = 1;
                    break;  
                    case 'Update 2':
                        $status_cycle = 2;
                    break;
                }

                if(array_search($taxReturn,$task_categories,true)){
                    $categories_id = array_search($taxReturn,$task_categories,true);
                }else{
                    $category = \App\TaskCategory::create([ 'name' => $taxReturn ]);
                    $categories_id = $category->id;
                    $task_categories = \App\TaskCategory::all()->pluck('name','id')->all();
                }

                if(array_search($cpaName,$clients,true)){
                    $client_id = array_search($cpaName,$clients,true);
                }else{
                    $username = $this->clean($cpaName);
                    $email = $username.'@mailunisonclient.uga';
                    $client = \App\CustomClient::create([
                        'username' => $username,
                        'email' => $email,
                        'password' => bcrypt('reset@123'),
                        'status'=>'active'
                    ]);
                    $client_id = $client->id;
                    $profile = new \App\ClientProfile;
                    $profile->title = $cpaName;
                    $profile->added_by = $manager_id;
                    $profile->manager_id = $manager_id;
                    $client->clientprofile()->save($profile);

                    /*$clientProfile = \App\ClientProfile::create([
                        'client_user_id'=> $client_id,
                        'title' => $cpaName,
                        'added_by' => $manager_id,
                        'manager_id' =>$manager_id,
                    ]);*/
                    
                    $clients = \App\CustomClient::all()->pluck('company_title','id')->all();
                }

                if(array_search($clientName,$subClients,true)){
                    $subclient_id = array_search($clientName,$subClients,true);
                }else{
                    $subclient = \App\SubClient::create([
                        'name' => $clientName,
                        'client_id' => $client_id
                    ]);
                    $subclient_id =  $subclient->id;
                    $subClients = \App\SubClient::all()->pluck('name','id')->all();
                }
                $task = \App\Task::create([
                    'task_category_id' => $categories_id,
                    'task_priority_id' => 5,
                    'task_status_id' =>$status_id,
                    'task_frequency_id' => 1,
                    'client_id' => $client_id,
                    'subclient_id' => $subclient_id,
                    'status_cycle' => $status_cycle,
                    'receive_date'=>$receivedDate,
                    'due_date' => $deliveryDate,
                    'taskYear'=>$taxYear,
                    'user_id'=>$manager_id,
                    'manager_id'=>$manager_id,
                    'title' => date('Y-m-d H:i:s'),
                ]);
                $task->user()->sync([$prepare_id]);
		        $task->user_review()->sync([$review_id]);
                if($manager_id){$task->user_id = $manager_id; $task->manager_id = $manager_id; $task->save();}
                if($sentDate && $sentDate != 'NULL'){ $task->complete_date = $sentDate; $task->save();}
                $task_id =  $task->id;
                
                if($prepareHourtime != 5 && $reviewHour != 0.10 && $prepareName != 'Preparer'){
                    $TimeEntries = \App\TimeEntries::create([
                        'task_id' => $task_id,
                        'user_id' => $prepare_id,
                        'hour' => $prepareHour,
                        'actual_hour' => $prepareHour,
                        'task_status' =>'In preparation',
                        'submit_date' =>$prepareDate,
                        'final_submit_date' => $prepareDateEnd,
                        'is_submited' => '1'
                    ]);
                    $TimeEntriesTrans = \App\TimeEntriesTransactions::create([
                        'time_entries_id' => $TimeEntries->id,
                        'hour' => $prepareHour,
                        'submit_date' => $prepareDate,
                        'end_date' =>$prepareDateEnd
                    ]);
                }
                if($reviewHourtime != 5 && $reviewHour != 0.10 && $reviewName != 'Preparer'){
                    $TimeEntries = \App\TimeEntries::create([
                        'task_id' => $task_id,
                        'user_id' => $review_id,
                        'hour' => $reviewHour,
                        'actual_hour' => $reviewHour,
                        'task_status' =>'In Review',
                        'submit_date' =>$reviewDate,
                        'final_submit_date' => $reviewDateEnd,
                        'is_submited' => '1'
                    ]);
                    $TimeEntriesTrans = \App\TimeEntriesTransactions::create([
                        'time_entries_id' => $TimeEntries->id,
                        'hour' => $reviewHour,
                        'submit_date' => $reviewDate,
                        'end_date' =>$reviewDateEnd
                    ]);
                }
            }else{
                $lineArray[] = $line;
            }
            $line++;
        }
        $lineText = '';
        if(count($lineArray)){ $lineText = implode(",", $lineArray).' Lines Not Import. Please check user name!'; }
        if($request->has('ajax_submit')){
            $response = ['message'=>trans('messages.task').' '.trans('messages.added').' '.$lineText , 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.added'));	
    }

    protected function clean($string) {
        $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
        $string = preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
        $string = preg_replace('/-+/', '-', $string); // Replaces multiple hyphens with single one.
        $username = substr($string, 0, 18);
        while (\App\CustomClient::where('username', $username)->count() > 0) {
            $username = substr($string, 0, 7);
            $uniqueId = time().mt_rand();
            $username = substr($username.$uniqueId, 0, 19);
        }
        return $username;
    }

    public function addWorkingDays($startDate, $adddays)
    {
        $retdate = $startDate;
        $sign = "+";
        if($adddays < 0){
            $adddays = $adddays*-1;
            $sign = "-";
        }
        while ($adddays > 0) {
            $retdate = date ( 'Y-m-d' , strtotime ( "$retdate {$sign}1 day" ) );

            $what_day = date("N", strtotime($retdate));
            if ( $what_day != 6 && $what_day != 7 ) // 6 and 7 are weekend
                $adddays--;

        };
        return $retdate;
    }

    public function deletealldata(){
        
        if(!Entrust::can('delete-task')){
	       return redirect('/task')->withErrors(trans('messages.permission_denied'));
		}
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
       //    \App\CustomClient::query()->truncate();
       // \App\ClientProfile::query()->truncate();
       //  \App\SubClient::query()->truncate();
        \App\TaxTask::query()->truncate();
        \App\TaxTimeEntries::query()->truncate();
        \App\TaxTimeEntriesTransactions::query()->truncate();
		\DB::table('tax_task_user')->truncate();
        \DB::table('tax_task_user_review')->truncate();
        \DB::table('tax_task_checklists')->truncate();
        \DB::table('tax_task_checklists_ans')->truncate();
        
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
       
        return redirect('/taxtask')->withSuccess('All Data '.trans('messages.deleted'));
    }

    public function deletealldata_client(){
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
       // \App\CustomClient::query()->truncate();
       // \App\ClientProfile::query()->truncate();
       // \App\SubClient::query()->truncate();
        return redirect('/client')->withSuccess('All Data '.trans('messages.deleted'));
    }
    public function client(Request $request){
        $this->validate($request, [
            'client_excel'  => 'required'
        ]);
        $csvFile = fopen($_FILES['client_excel']['tmp_name'], 'r');
        fgetcsv($csvFile);
        $getarray = array();
        $clients = \App\CustomClient::all()->pluck('company_title','id')->all();
        $users = \App\User::all()->pluck('full_name','id')->all();
        $subClients = \App\SubClient::all()->pluck('name','id')->all();
        $lineArray = array();
        $line = 2;
        while(($getData = fgetcsv($csvFile, 20000, ",")) !== FALSE)
        {
            $companyName = $getData[0];
            $companyName = preg_replace('/[^A-Za-z0-9 ]/', '', $companyName); // Removes special chars.
            $first_name = $getData[1];
            $first_name = preg_replace('/[^A-Za-z0-9 ]/', '', $first_name);
            $last_name = $getData[2];
            $last_name = preg_replace('/[^A-Za-z0-9 ]/', '', $last_name);
            $subclientTitle = $getData[3];
            $subclientTitle = preg_replace('/[^A-Za-z0-9 ]/', '', $subclientTitle);
            $phone = $getData[4];
            $phone = preg_replace('/[^A-Za-z0-9 ]/', '', $phone);
            $email_address = $getData[5];
            $managerName = $getData[6];

            if(array_search($managerName,$users,true)){
                $manager_id = array_search($managerName,$users,true);
                $status_cycle = 0;
                
                if(array_search($companyName,$clients,true)){
                    $client_id = array_search($companyName,$clients,true);
                }else{
                    $username = $this->clean($companyName);
                    $email = $username.'@mailunisonclient.uga';
                    if(filter_var($email_address, FILTER_VALIDATE_EMAIL)) {
                        $email = $email_address;
                    }
                    $client = \App\CustomClient::create([
                        'username' => $username,
                        'email' => $email,
                        'password' => bcrypt('reset@123'),
                        'status'=>'active'
                    ]);
                    $client_id = $client->id;
                    $profile = new \App\ClientProfile;
                    $profile->title = $companyName;
                    $profile->first_name = $first_name;
                    $profile->last_name = $last_name;
                    $profile->added_by = $manager_id;
                    $profile->work_phone = $phone;
                    $profile->manager_id = $manager_id;
                    $client->clientprofile()->save($profile);
                    $clients[$client_id] = $companyName;
                    //$clients = \App\CustomClient::all()->pluck('company_title','id')->all();
                }
                if($subclientTitle){
                    if(array_search($subclientTitle,$subClients,true)){
                        $subclient_id = array_search($subclientTitle,$subClients,true);
                    }else{
                        $subclient = \App\SubClient::create([
                            'name' => $subclientTitle,
                            'client_id' => $client_id
                        ]);
                        $subclient_id =  $subclient->id;
                        $subClients[$subclient_id] = $subclientTitle;
                        //$subClients = \App\SubClient::all()->pluck('name','id')->all();
                    }
                }
            }else{
                $lineArray[] = $line;
            }
            $line++;
        }
        $lineText = '';
        if(count($lineArray)){ $lineText = implode(",", $lineArray).' Lines Not Import. Please check manager name!'; }
        if($request->has('ajax_submit')){
            $response = ['message'=>trans('messages.clients').' '.trans('messages.added').' '.$lineText , 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withSuccess(trans('messages.clients').' '.trans('messages.added'));	
    }
   /* public function import(Request $request) {
        $this->validate($request, [
            'select_file'  => 'required|mimes:xls,xlsx'
        ]);
        $path = $request->file('select_file')->getRealPath();
        // $data = Excel::load($path, function($reader) {})->get();
        $data = Excel::import(new CustomersImport, $path);
        return back()->with('success', 'Excel Data Imported successfully.');
    }*/
}