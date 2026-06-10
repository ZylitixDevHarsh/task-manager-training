<?php
function delete_form($value,$param = array()){
    $name = (array_key_exists('name', $param)) ? $param['name'] : randomString(10);
    $form_option = ['method' => 'DELETE',
        'route' => $value,
        'class' => 'form-inline',
        'id' => $name.'_'.$value[1]
        ];

    $label = (array_key_exists('label', $param)) ? $param['label'] : '';
    if(array_key_exists('redirect', $param))
        $form_option['data-redirect'] = $param['redirect'];
    if(array_key_exists('ajax', $param))
        $form_option['data-submit'] = $param['ajax'];
    if(array_key_exists('table-refresh', $param))
        $form_option['data-table-refresh'] = $param['table-refresh'];
    if(array_key_exists('refresh-content', $param))
        $form_option['data-refresh'] = $param['refresh-content'];

    $form = Form::open($form_option);
    $form .= Html::decode(Form::button('<i class="fa fa-trash-o"></i> '.$label,['data-toggle' => 'tooltip', 'title' => trans('messages.delete'), 'class' => 'btn btn-danger btn-xs', 'data-submit-confirm-text' => 'Yes', 'type' => 'submit']));
    return $form .= Form::close();
}

function getClient(){
    	
    $clients=array();
    $clients1 = \App\CustomClient::where('status', 'active')->whereHas('clientprofile',function($qry){
            $manager_ids = \DB::table('client_user')->where('user_id',\Auth::user()->id)->pluck('client_id')->all();
            $qry->whereIn('client_user_id',$manager_ids);
        })->get()->pluck('full_name_with_company','id')->all();

    $clients = \App\CustomClient::where('status', 'active')->whereHas('clientprofile',function($qry){
        $manager_ids = \App\TeamUser::groupBy('team_leader_id')->where('user_id',\Auth::user()->id)->pluck('team_leader_id','id')->all();
        $manager_ids_2 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids)->pluck('team_leader_id','id')->all();
        $manager_ids_3 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids_2)->pluck('team_leader_id','id')->all();
        $manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2,$manager_ids_3), SORT_REGULAR);
        array_push($manager_ids, \Auth::user()->id);
        $qry->whereIn('manager_id',$manager_ids);
    })->get()->pluck('full_name_with_company','id')->all();

    if( !empty($clients1))
    {
        foreach($clients1 as $k => $v){
            $clients[$k] = $v;
        }
    }
    return $clients;
}

function getTaxClient(){
    	
    $clients=array();
    $clients1 = \App\CustomClient::whereHas('clientprofile',function($qry){
            $manager_ids = \DB::table('client_user')->where('user_id',\Auth::user()->id)->pluck('client_id')->all();
            $qry->whereIn('client_user_id',$manager_ids);
          
        })->get()->pluck('full_name_with_company_manager','id')->all();

    $clients = \App\CustomClient::whereHas('clientprofile',function($qry){
            $qry->whereHas('manager',function($qry2){
                $qry2->whereHas('profile',function($qry3){
                    $qry3->whereIn('user_access_type',[2,3]); /***here 2-Tax, 3-Account,tax(both) **/
                  
                });
            });
        })->get()->pluck('full_name_with_company_manager','id')->all();

    if( !empty($clients1))
    {
        foreach($clients1 as $k => $v){
            $clients[$k] = $v;
        }
    }
    return $clients;
}

function getTaxAdhocClient(){
    	
    $clients=array();
    $clients1 = \App\CustomClient::whereHas('clientprofile',function($qry){
            $manager_ids = \DB::table('client_user')->where('user_id',\Auth::user()->id)->pluck('client_id')->all();
            $qry->whereIn('client_user_id',$manager_ids);
            $qry->where('service_type_id',4);
        })->get()->pluck('full_name_with_company_manager','id')->all();

    $clients = \App\CustomClient::whereHas('clientprofile',function($qry){
            $qry->whereHas('manager',function($qry2){
                $qry2->whereHas('profile',function($qry3){
                    $qry3->whereIn('user_access_type',[2,3]); /***here 2-Tax, 3-Account,tax(both) **/
                    $qry3->where('service_type_id',4);
                });
            });
        })->get()->pluck('full_name_with_company_manager','id')->all();

    if( !empty($clients1))
    {
        foreach($clients1 as $k => $v){
            $clients[$k] = $v;
        }
    }
    return $clients;
}

function progressColor($progress){
    if($progress <= 20)
        return 'danger';
    elseif($progress>20  && $progress <=50)
        return 'warning';
    elseif($progress>50  && $progress <=75)
        return 'info';
    else
        return 'success';
}

function getTaskStatus($task,$label_size = ''){
    if($task->progress < 100)
        $status = '<span class="label label-'.progressColor($task->progress).' '.$label_size.'">'.trans('messages.pending').'</span>';
    elseif($task->progress == 100)
        $status = '<span class="label label-success'.' '.$label_size.'">'.trans('messages.complete').'</span>';

    if($task->due_date < date('Y-m-d') && $task->progress < 100){
        $by_days = dateDiff($task->due_date,date('Y-m-d')) - 1;
        $status = '<span class="label label-danger'.' '.$label_size.'">'.trans('messages.overdue').' by '.$by_days.' '.trans('messages.days').'</span>';
    }
    return $status;
}

function dateDiff($date1,$date2){
    if($date2 > $date1)
        return date_diff(date_create($date1),date_create($date2))->days + 1;
    else
        return date_diff(date_create($date2),date_create($date1))->days + 1;
}

function getLocation($user_id = '',$date = ''){
    if($user_id == '')
        $user_id = Auth::user()->id;

    if($date == '')
        $date = date('Y-m-d');
    
    $user_location = \App\UserLocation::whereUserId($user_id)->where('from_date','<=',$date)->where('to_date','>=',$date)->first();

    if(!$user_location)
        $user_location = \App\UserLocation::whereUserId($user_id)->where('from_date','<=',$date)->whereNull('to_date')->orderBy('from_date','desc')->first();

    if($user_location)
        return $user_location;
    else
        return;
}

function checkManualAccess(){
    $user_id = Auth::user()->id;
    $todayDate = date('Y-m-d H:i:s');
    $user_access = \App\TaskManualAccess::where('user_id',$user_id)->where('start_time','<=',$todayDate)->where('end_time','>=',$todayDate)->first();

    if($user_access)
        return true;
    else
        return false;
}

function checkManualAccessForAll(){
    $todayDate = date('Y-m-d H:i:s');
    $user_access = \App\TaskManualAccess::where('user_id','424')->where('added_by','1')->where('start_time','<=',$todayDate)->where('end_time','>=',$todayDate)->first();
    if($user_access)
        return true;
    else
        return false;
}

function getManagers(){
    $top_designation_id = \Auth::user()->Profile->Designation->top_designation_id;
    if($top_designation_id){
        return \App\User::with('profile')->whereHas('profile',function($qry) use($top_designation_id){
            $qry->where('designation_id',$top_designation_id);
        })->get()->all();
    }
    return [];
}
function getUserRoleInTask($task){
    $user_id = \Auth::user()->id;
    $tpe =  array();
   $pre = $rev = $docu ='';
    
    foreach($task->taxuser as $user){
        if($user_id == $user->id){
            $tpe = config('config.active_stages_for_preparer');
            $pre = $user->id;
        }
    }
    foreach($task->user_review as $user){
        if($user_id == $user->id){
            $tpe = config('config.active_stages_for_reviewer');
            $rev = $user->id;
        }
    }
    foreach($task->user_documenter as $user){
        if($user_id == $user->id){
            $tpe = config('config.active_stages_for_documenter');
            $docu = $user->id;
        }
    }
  
    
    /** For Preparer **/
    if($docu !='' && $pre !=''){
        $tpe = array_merge(config('config.active_stages_for_preparer'), config('config.active_stages_for_documenter'));
    }
    
    /** For Documentor **/
    if($rev !=''&& $docu !=''){
        $tpe = array_merge(config('config.active_stages_for_reviewer'), config('config.active_stages_for_documenter'));
    }
     
    /** For Preparer & reviewer same **/
    if($pre !='' || $rev != ''){
        if($pre == $rev) $tpe = array_merge(config('config.active_stages_for_preparer'), config('config.active_stages_for_reviewer')); 
    }
    
    /** For Manager **/
    if(in_array(\Auth::user()->Profile->designation_id, config('config.manager_designation_ids'))){
        $tpe = array_merge($tpe, config('config.active_stages_for_manager'));
    }
    
    /** For Reviewer **/
    if($rev !=''){
        $tpe = array_merge( $tpe ,config('config.active_stages_for_documenter'));
    }
    return $tpe;
}
function decimal_to_time($decimal) {
    if (strpos($decimal, '.') !== false) {
        $timeArr = explode('.', $decimal);
        $hours = $timeArr[0];
        $m = strlen($timeArr[1]);
        if($m==1){$m = $timeArr[1] / 10;}else{ $m = $timeArr[1] / 100; }
        $minutes = floor($m * 60);
        //$minutes = round($minutes, 2);
        $minutes = substr($minutes, 0, 2);
    }else{
        $hours = $decimal;
        $minutes = 00;
    }
    /*$hours = floor($decimal / 60);
    $minutes = floor($decimal % 60);
    $seconds = $decimal - (int)$decimal;
    $seconds = round($seconds * 60);*/

    return str_pad($hours, 2, "0", STR_PAD_LEFT) . ":" . str_pad($minutes, 2, "0", STR_PAD_LEFT);
}
function getAccountAccessType($user_id){
    $account_access_type = \App\Profile::where('user_id','=',$user_id)->pluck('user_access_type','id')->first();
    return $account_access_type;    
}
function getUserChecklistsAccessInTask($id, $stageTitle = 'In preparation'){
    $userid = \Auth::user()->id;
    switch($stageTitle){
        case  'In preparation':
            $records = \DB::table('tax_task_user')->where('task_id',$id)->where('user_id',$userid)->get();
            if(count($records)){
                return TRUE;
            }
        break;
        case  'In Review':
            $records = \DB::table('tax_task_user_review')->where('task_id',$id)->where('user_id',$userid)->get();
            if(count($records)){
                return TRUE;
            }
        break;
    }
    return FALSE;
}
function getSecondReviewerInTask($task_id,$type=''){
   
    if($type=='checkSecondUserId'){ /*** Check Second reviewer userId */
        $records = \DB::table('tax_task_user_review')->where('type',1)->where('user_id',\Auth::user()->id)->where('task_id',$task_id)->get();
    }elseif($type=='checkUserId'){ /*** Check First reviewer userId */
        $records = \DB::table('tax_task_user_review')->where('type',0)->where('user_id',\Auth::user()->id)->where('task_id',$task_id)->get();
    }else{
        $records = \DB::table('tax_task_user_review')->where('type',1)->where('task_id',$task_id)->get();
    }
    if($records && count($records)){
            return true;
    }
      
    return false;
}
function getDesignation($user, $self = 0){
    if($user->is_hidden)
        return \App\Designation::all()->pluck('id')->all();
    elseif($user->can('manage-all-designation'))
        return \App\Designation::whereIsHidden(0)->get()->pluck('id')->all();
    elseif($user->can('manage-subordinate-designation')){
        $childs = childDesignation($user->Profile->designation_id,1);
        if($self)
            array_push($childs, $user->Profile->designation_id);
        return $childs;
    } else
        return ($self) ? \App\Designation::whereId($user->Profile->designation_id)->pluck('id')->all() : [];
}

function getAccessibleUser($user_id = null,$self = 1){
    if(!$user_id)
        $user_id = \Auth::user()->id;

    $user = \App\User::find($user_id);

    $query = \App\User::with('profile')->whereHas('profile',function($qry) use($user,$self){
        $qry->whereIn('designation_id',getDesignation($user,1));
    });

    $location_users = array();
    if(!config('config.location_level')){
        $location_users = \App\User::with('profile')->whereHas('profile',function($qry) use($user){
            $qry->whereLocationId($user->Profile->location_id);
        })->get()->pluck('id')->all();
        $query->whereIn('id',$location_users);
    }
    
    if(\Auth::user()->Profile->Designation->Department->id != 1){
        $query->whereHas('profile.designation',function($q){
            $q->where('department_id',\Auth::user()->Profile->Designation->Department->id);
        });
    }
    
    if(!Entrust::can('change-user-status')){
        $query->where('status', 'active');
    }
    return $query;
}

function getAccessibleUserList($user_id = null, $self = 0){
    $query = getAccessibleUser($user_id,$self);
    return $query->get()->pluck('id')->all();
}

function getAccessibleTaxUser($user_id = null,$self = 0){
    if(!$user_id)
        $user_id = \Auth::user()->id;

    $user = \App\User::find($user_id);

    $query = \App\User::whereHas('profile',function($qry){$qry->whereIn('user_access_type',[2,3]); });
    $query->where('status', 'active');
    
  /*  if(\Auth::user()->Profile->Designation->Department->id != 1){
        $query->whereHas('profile.designation',function($q){
            $q->where('department_id',\Auth::user()->Profile->Designation->Department->id);
        });
    }*/
    return $query;
}

function getAccessibleClient($user_id = null,$self = 0){
    if(!$user_id)
        $user_id = \Auth::user()->id;
    $user = \App\User::find($user_id);

    $query = \App\CustomClient::with(['clientprofile','clientprofile.manager']);
    return $query;
}

function getAccessibleClientList($user_id = null, $self = 0){
    //$query = getAccessibleClient($user_id,$self);
    $query = \App\User::with('profile')->whereHas('profile',function($qry){
        $qry->whereIn('designation_id',config('config.manager_designation_ids'));
    });
    return $query->get()->pluck('id')->all();
}

function setupGuide(){

    $url = \Request::path();
    $con = is_numeric(strpos($url, 'configuration'));

    $setup = \App\Setup::orderBy('id','asc')->get();
    $setup_total = 0;
    $setup_completed = 0;
    foreach($setup as $value){
        $setup_total += config('setup.'.$value->module.'.weightage');
        if($value->completed)
            $setup_completed += config('setup.'.$value->module.'.weightage');
    }
    $setup_percentage = ($setup_total) ? round(($setup_completed/$setup_total) * 100) : 0;

    return view('global.setup_guide',compact('setup_percentage','setup','con'))->render();
}

function logoExists(){
    return (File::exists(config('constant.upload_path.logo').config('config.logo')) && config('config.logo'));
}

function menuAvailable($menus,$menu){
    $menu_item = $menus->where('name',$menu)->first();
    return $menu_item->visible;
}

function menuAttr($menus,$menu){
    $menu_item = $menus->where('name',$menu)->first();

    if($menu_item)
        return 'data-position="'.(($menu_item->order == null) ? $menu_item->id : $menu_item->order).'" data-visible="'.$menu_item->visible.'"';
    else
        return '';
}

function setEncryptionKey(){
    if(!config('code.encryption_key')){
        $config = config('code');
        $config['encryption_key'] = randomString(32);
        write2Config($config,'code');
    }
    config(['app.key' => config('code.encryption_key')]);
}

function backupDatabase(){
    try {
        $db_export = \App\Helper\Shuttle_Dumper::create(array(
            'host' => config('database.connections.primary.host'),
            'username' => config('database.connections.primary.username'),
            'password' => config('database.connections.primary.password'),
            'db_name' => config('database.connections.primary.database'),
        ));
        $filename = 'backup_'.date('Y_m_d_H_i_s').'.sql.gz';
        $db_export->dump($filename);
        return ['status' => 'success','filename' => $filename];
    } catch(\App\Helper\Shuttle_Exception $e) {
        $message = $e->getMessage(); 
        return ['status' => 'error'];
    }
}

function getColor(){
    $color = ['warning','danger','success','info','primary'];
    $index=array_rand($color);
    return $color[$index];
}

function showDateTime($time = ''){
    if($time == '')
        return;

    $format = config('config.date_format') ? : 'm-d-Y';
    if(config('config.time_format'))
        return date('m-d-Y, h:i a',strtotime($time));
    else
        return date($format.',H:i',strtotime($time));
}

function showDate($date = ''){
    if($date == '' || $date == null)
        return;

    $format = 'm-d-Y';
    return date($format,strtotime($date));
}

function convertDate($date = ''){
    if($date == '' || $date == null)
        return;
    //$format = config('config.date_format') ? : 'Y-m-d';

    //return Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
    $adate = explode('-', $date);
    return date('Y-m-d',strtotime($adate[1].'-'.$adate[0].'-'.$adate[2]));
}

function createLineTreeView($array, $currentParent = 1, $currLevel = 0, $prevLevel = -1) {
    foreach ($array as $categoryId => $category) {
    if ($currentParent == $category['parent_id']) {                       
        if ($currLevel > $prevLevel) echo " <ul class='tree'> "; 
        if ($currLevel == $prevLevel) echo " </li> ";
        
            echo '<li>'.$category['name'];

        if ($currLevel > $prevLevel) { $prevLevel = $currLevel; }
        $currLevel++; 
        createLineTreeView ($array, $categoryId, $currLevel, $prevLevel);
        $currLevel--;               
        }   
    }
    if ($currLevel == $prevLevel) echo " </li>  </ul> ";
}

function getChilds($array, $currentParent = 1, $id = 0, $currLevel = 0, $prevLevel = -1) {
    STATIC $child = array();
    foreach ($array as $categoryId => $category) {
    if ($currentParent == $category['parent_id']) {  
        if ($currLevel > $prevLevel){} 
        if ($currLevel == $prevLevel){}
        if($id == 0)
            $child[$categoryId] = $category['name'];
        else
            $child[] = $categoryId;
        if ($currLevel > $prevLevel) { $prevLevel = $currLevel; }
        $currLevel++; 
        getChilds($array, $categoryId, $id, $currLevel, $prevLevel);
        $currLevel--;               
        }   
    }
    if ($currLevel == $prevLevel){}
    return $child;
}

function getTerritoryHeadUserIds(){
    /** 
     * Here 5 is Territory Head Role Ids.
     * Get User_ID in Array Format
     * 
    */
   return DB::table('users')->select('users.id')->join('role_user', 'role_user.user_id', '=', 'users.id')->whereIn('role_user.role_id', [5,6])->get()->pluck('id');
}

function childLocation($location_id = '', $id = 0){

    $tree = array();
    $locations = \App\Location::whereNotNull('top_location_id')->get();
    foreach($locations as $location){
        $tree[$location->id] = array(
            'parent_id' => $location->top_location_id,
            'name' => $location->name
        );
    }
    return getChilds($tree,$location_id,$id);
}

function childDesignation($designation_id = '', $id = 0){
    if($designation_id == '')
        $designation_id = Auth::user()->Profile->designation_id;

    if(!config('config.subordinate_level')){
        return ($id) ? \App\Designation::whereTopDesignationId($designation_id)->get()->pluck('id')->all() :
        \App\Designation::whereTopDesignationId($designation_id)->get()->pluck('full_designation','id')->all();
    }

    $tree = array();
    $designations = \App\Designation::whereNotNull('top_designation_id')->get();
    foreach($designations as $designation){
        $tree[$designation->id] = array(
            'parent_id' => $designation->top_designation_id,
            'name' => $designation->full_designation
        );
    }
    return getChilds($tree,$designation_id,$id);
}

function getParent($designation_id){
    $designations = \App\Designation::all()->pluck('top_designation_id','id')->all();
    return getParentDesignation($designation_id,$designations);
}

function getParentDesignation($designation_id, $data, $parents=array()) {
    $parent_id = isset($data[$designation_id]) ? $data[$designation_id] : null;
    if ($parent_id != null) {
        $parents[] = $parent_id;
        return getParentDesignation($parent_id, $data, $parents);
    }
    return $parents;
}

function isChild($child_designation_id,$parent_designation_id = ''){
    if($parent_designation_id == '')
        $parent_designation_id = Auth::user()->Profile->designation_id;

    $childs = childDesignation($parent_designation_id, 1);
    if(in_array($child_designation_id,$childs))
        return true;
    else
        return false;
}

function ipRange($network, $ip) {
    $network=trim($network);
    $orig_network = $network;
    $ip = trim($ip);
    if ($ip == $network) {
        return TRUE;
    }
    $network = str_replace(' ', '', $network);
    if (strpos($network, '*') !== FALSE) {
        if (strpos($network, '/') !== FALSE) {
            $asParts = explode('/', $network);
            $network = @ $asParts[0];
        }
        $nCount = substr_count($network, '*');
        $network = str_replace('*', '0', $network);
        if ($nCount == 1) {
            $network .= '/24';
        } else if ($nCount == 2) {
            $network .= '/16';
        } else if ($nCount == 3) {
            $network .= '/8';
        } else if ($nCount > 3) {
            return TRUE;
        }
    }

    $d = strpos($network, '-');
    if ($d === FALSE) {
        $ip_arr = explode('/', $network);
        if (!preg_match("@\d*\.\d*\.\d*\.\d*@", $ip_arr[0], $matches)){
            $ip_arr[0].=".0"; 
        }
        $network_long = ip2long($ip_arr[0]);
        $x = ip2long($ip_arr[1]);
        $mask = long2ip($x) == $ip_arr[1] ? $x : (0xffffffff << (32 - $ip_arr[1]));
        $ip_long = ip2long($ip);
        return ($ip_long & $mask) == ($network_long & $mask);
    } else {
        $from = trim(ip2long(substr($network, 0, $d)));
        $to = trim(ip2long(substr($network, $d+1)));
        $ip = ip2long($ip);
        return ($ip>=$from and $ip<=$to);
    }
}

function randomString($length,$type = 'token'){
    if($type == 'password')
        $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=+;:,.?";
    elseif($type == 'username')
        $chars = "abcdefghijklmnopqrstuvwxyz0123456789";
    else
         $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    $token = substr( str_shuffle( $chars ), 0, $length );
    return $token;
}

function defaultDB(){
    config([
        'database.connections.primary.host' => config('db.hostname'),
        'database.connections.primary.username' => config('db.username'),
        'database.connections.primary.password' => config('db.password'),
        'database.connections.primary.database' => config('db.database')
    ]);
}

function checkDBConnection(){
    $link = @mysqli_connect(config('database.connections.primary.host'), 
        config('database.connections.primary.username'), 
        config('database.connections.primary.password'));

    if($link)
        return mysqli_select_db($link,config('database.connections.primary.database'));
    else
        return false;
}

function setConfig($config_vars){

    foreach($config_vars as $config_var){
        config(['config.'.$config_var->name => (isset($config_var->value) && $config_var->value != '' && $config_var->value != null) ? $config_var->value : config('config.'.$config_var->name)]);
    }

    config([
    'mail.driver' => ($config_vars->where('name','driver')->first()) ? $config_vars->where('name','driver')->first()->value : config('constant.mail_default.driver'),
    'mail.from.address' => ($config_vars->where('name','from_address')->first()) ? $config_vars->where('name','from_address')->first()->value : config('constant.mail_default.from_address'),
    'mail.from.name' => ($config_vars->where('name','from_name')->first()) ? $config_vars->where('name','from_name')->first()->value : config('constant.mail_default.from_name'),
    'mail.encryption' => ($config_vars->where('name','encryption')->first()) ? $config_vars->where('name','encryption')->first()->value : ''
    ]);

    if(config('mail.driver') == 'smtp'){
        config([
        'mail.host' => ($config_vars->where('name','host')->first()) ? $config_vars->where('name','host')->first()->value : '',
        'mail.port' => ($config_vars->where('name','port')->first()) ? $config_vars->where('name','port')->first()->value : '',
        'mail.username' => ($config_vars->where('name','username')->first()) ? $config_vars->where('name','username')->first()->value : '',
        'mail.password' => ($config_vars->where('name','password')->first()) ? $config_vars->where('name','password')->first()->value : ''
        ]);
    }

    if(config('mail.driver') == 'mailgun'){
        config([
        'mail.host' => ($config_vars->where('name','mailgun_host')->first()) ? $config_vars->where('name','mailgun_host')->first()->value : '',
        'mail.port' => ($config_vars->where('name','mailgun_port')->first()) ? $config_vars->where('name','mailgun_port')->first()->value : '',
        'mail.username' => ($config_vars->where('name','mailgun_username')->first()) ? $config_vars->where('name','mailgun_username')->first()->value : '',
        'mail.password' => ($config_vars->where('name','mailgun_password')->first()) ? $config_vars->where('name','mailgun_password')->first()->value : '',
        'services.mailgun.domain' => ($config_vars->where('name','mailgun_domain')->first()) ? $config_vars->where('name','mailgun_domain')->first()->value : '',
        'services.mailgun.secret' => ($config_vars->where('name','mailgun_secret')->first()) ? $config_vars->where('name','mailgun_secret')->first()->value : '',
        ]);
    }
    
   if(config('mail.driver') == 'microsoftgraphapi'){
        config([
        'mail.access_token_url' => ($config_vars->where('name','access_token_url')->first()) ? $config_vars->where('name','access_token_url')->first()->value : '',
        'mail.refresh_token' => ($config_vars->where('name','refresh_token')->first()) ? $config_vars->where('name','refresh_token')->first()->value : '',
        'mail.grant_type' => ($config_vars->where('name','grant_type')->first()) ? $config_vars->where('name','grant_type')->first()->value : '',
        'mail.scope' => ($config_vars->where('name','scope')->first()) ? $config_vars->where('name','scope')->first()->value : '',
        'mail.client_secret' => ($config_vars->where('name','client_secret')->first()) ? $config_vars->where('name','client_secret')->first()->value : '',
        'mail.client_id' => ($config_vars->where('name','client_id')->first()) ? $config_vars->where('name','client_id')->first()->value : '',
        'mail.access_token' => ($config_vars->where('name','access_token')->first()) ? $config_vars->where('name','access_token')->first()->value : '',
        ]);
    }
    if(config('mail.driver') == 'mandrill'){
        config([
            'services.mandrill.secret' => ($config_vars->where('name','mandrill_secret')->first()) ? $config_vars->where('name','mandrill_secret')->first()->value : ''
        ]);
    }           
}

function createSlug($string){
   if(checkUnicode($string))
        $slug = str_replace(' ', '-', $string);
   else
        $slug = preg_replace('/[^A-Za-z0-9-]+/', '-', strtolower($string));
   return $slug;
}

function checkUnicode($string)
{
    if(strlen($string) != strlen(utf8_decode($string)))
    return true;
    else
    return false;
}

function toWord($word){
    $word = str_replace('_', ' ', $word);
    $word = str_replace('-', ' ', $word);
    $word = ucwords($word);
    return $word;
}

function getCustomFields($form, $custom_field_values = array()){
    
    $custom_fields = \App\CustomField::whereForm($form)->get();

    foreach($custom_fields as $custom_field){
      
      $c_values = (array_key_exists($custom_field->name, $custom_field_values)) ? $custom_field_values[$custom_field->name] : '';
      $options = explode(',',$custom_field->options);

      $required = '';
      
      echo '<div class="form-group">';
      echo '<label for="'.$custom_field->name.'">'.$custom_field->title.'</label>';
      
      if($custom_field->type == 'select'){
        echo '<select class="form-control input-xlarge select2me" placeholder="'.trans('messages.select_one').'" id="'.$custom_field->name.'" name="'.$custom_field->name.'"'.$required.'>
        <option value="">'.trans('messages.select_one').'</option>';
        foreach($options as $option){
            if($option == $c_values)
                echo '<option value="'.$option.'" selected>'.ucfirst($option).'</option>';
            else
                echo '<option value="'.$option.'">'.ucfirst($option).'</option>';
        }
        echo '</select>';
      }
      elseif($custom_field->type == 'radio'){
        echo '<div>
            <div class="radio">';
            foreach($options as $option){
                if($option == $c_values)
                    $checked = "checked";
                else
                    $checked = "";
                echo '<label><input type="radio" name="'.$custom_field->name.'" id="'.$custom_field->name.'" value="'.$option.'" '.$required.' '.$checked.' class="icheck"> '.ucfirst($option).'</label> ';
            }
        echo '</div>
        </div>';
      }
      elseif($custom_field->type == 'checkbox'){
        echo '<div>
            <div class="checkbox">';
            foreach($options as $option){
                if(in_array($option,explode(',',$c_values)))
                    $checked = "checked";
                else
                    $checked = "";
                echo '<label><input type="checkbox" name="'.$custom_field->name.'[]" id="'.$custom_field->name.'" value="'.$option.'" '.$checked.' '.$required.' class="icheck"> '.ucfirst($option).'</label> ';
            }
        echo '</div>
        </div>';
      }
      elseif($custom_field->type == 'textarea')
       echo '<textarea class="form-control" data-limit="'.config('config.textarea_limit').'" placeholder="'.$custom_field->title.'" name="'.$custom_field->name.'" cols="30" rows="3" id="'.$custom_field->name.'"'.$required.' data-show-counter=1 data-autoresize=1>'.$c_values.'</textarea><span class="countdown"></span>';
      else
        echo '<input class="form-control '.(($custom_field->type == 'date') ? 'datepicker' : '').'" value="'.$c_values.'" placeholder="'.$custom_field->title.'" name="'.$custom_field->name.'" type="text" value="" id="'.$custom_field->name.'"'.$required.' '.(($custom_field->type == 'date') ? 'readonly' : '').'>';
      echo '</div>';
    }
}

function putCustomHeads($form, $col_heads){
    $custom_fields = \App\CustomField::whereForm($form)->get();
    foreach($custom_fields as $custom_field)
        array_push($col_heads, $custom_field->title);
    return $col_heads;
}

function validateCustomField($form,$request){
    $custom_validation = array();
    $custom_fields = \App\CustomField::whereForm($form)->get();
    $friendly_names = array();
    foreach($custom_fields as $custom_field){
        if($custom_field->is_required){
            $custom_validation[$custom_field->name] = 'required'.(($custom_field->type == 'date') ? '|date' : '').(($custom_field->type == 'number') ? '|numeric' : '').(($custom_field->type == 'email') ? '|email' : '').(($custom_field->type == 'url') ? '|url' : '');
            $friendly_names[$custom_field->name] = $custom_field->title;
        }
   }

   $validation = \Validator::make($request->all(),$custom_validation);
   $validation->setAttributeNames($friendly_names);
   return $validation;
}

function fetchCustomValues($form){
    $rows = \DB::table('custom_fields')
    ->join('custom_field_values','custom_field_values.custom_field_id','=','custom_fields.id')
    ->where('form','=',$form)
    ->select(\DB::raw('unique_id,custom_field_id,value,type'))
    ->get();
    $values = array();
    foreach($rows as $row){
        $field_values = [];
        $value = '';
        if($row->type == 'checkbox'){
            $field_values = explode(',',$row->value);
            $value .= '<ol>';
            foreach($field_values as $fv)
                $value .= '<li>'.toWord($fv).'</li>';
            $value .= '</ol>';
        } else
        $value = toWord($row->value);

        $values[$row->unique_id][$row->custom_field_id] = $value;
    }
    return $values;
}

function getCustomFieldValues($form,$id){
    return \DB::table('custom_fields')
    ->join('custom_field_values','custom_field_values.custom_field_id','=','custom_fields.id')
    ->where('form','=',$form)
    ->where('unique_id','=',$id)
    ->pluck('value','name')->all();
}

function getCustomColId($form){
    return \App\CustomField::whereForm($form)->pluck('id')->all();
}

function storeCustomField($form, $id, $request){
    $custom_fields = \App\CustomField::whereForm($form)->get();
    foreach($custom_fields as $custom_field){
        $custom_field_value = new \App\CustomFieldValue;
        $value = $request[$custom_field->name];
        if(is_array($value))
            $value = implode(',',$value);
        $custom_field_value->value = $value;
        $custom_field_value->custom_field_id = $custom_field->id;
        $custom_field_value->unique_id = $id;
        $custom_field_value->save();
    }
}

function storeTaskRecurring($id, $request){
    $taskRecurring = new \App\TaskRecurring;
    $taskRecurring->task_frequency_id = $request['task_frequency_id'];
    $taskRecurring->origin_task_id = $id;
    $taskRecurring->task_title = $request['title'];
    $taskRecurring->client_id = $request['client_id'];
    $taskRecurring->subclient_id = $request['subclient_id'];
    $taskRecurring->user_id = \Auth::user()->id;
    $taskRecurring->recurring_start_date = convertDate($request['frequency_start_date']);
    $taskRecurring->recurring_end_date = convertDate($request['frequency_end_date']);
    $taskRecurring->save();
}

function updateCustomField($form, $id, $request){
    $custom_fields = \App\CustomField::whereForm($form)->get();
    foreach($custom_fields as $custom_field){
        $value = array_key_exists($custom_field->name, $request) ? $request[$custom_field->name] : '';

        if(is_array($value))
            $value = implode(',',$value);

        $custom = \DB::table('custom_fields')
            ->join('custom_field_values','custom_field_values.custom_field_id','=','custom_fields.id')
            ->where('form','=',$form)
            ->where('name','=',$custom_field->name)
            ->where('unique_id','=',$id)
            ->select(\DB::raw('custom_field_values.id'))
            ->first();

        if($custom)
            $custom_field_value = \App\CustomFieldValue::find($custom->id);
        else
            $custom_field_value = new \App\CustomFieldValue;
        $custom_field_value->value = $value;
        $custom_field_value->custom_field_id = $custom_field->id;
        $custom_field_value->unique_id = $id;
        $custom_field_value->save();
    }
}

function deleteCustomField($form, $id){
    $data = \DB::table('custom_field_values')
        ->join('custom_fields','custom_fields.id','=','custom_field_values.custom_field_id')
        ->where('form','=',$form)
        ->where('unique_id','=',$id)
        ->delete();
       
}

function deleteTimeEntriesField($id){
    $task = \App\Task::find($id);
    $timeEntries = $task->TimeEntries->all();
    foreach($timeEntries as $e){
        $data = \DB::table('time_entries_transactions')->where('time_entries_id','=',$e->id)->delete();
    }
    $data = \DB::table('time_entries')->where('task_id','=',$id)->delete();
}    
function deleteTaxTimeEntriesField($id){
    //$task = \App\TaxTask::find($id);
    $timeEntries = \DB::table('tax_time_entries')->where('task_id','=',$id)->get();
    foreach($timeEntries as $e){
        $data = \DB::table('tax_time_entries_transactions')->where('time_entries_id','=',$e->id)->delete();
    }
    $data = \DB::table('tax_time_entries')->where('task_id','=',$id)->delete();
}

function deleteSupportTimeEntriesField($id){
    $task = \App\SupportTask::find($id);
   
    $timeEntries = $task->TimeEntries->all();
  
    foreach($timeEntries as $e){
        $data = \DB::table('support_time_entries_transactions')->where('time_entries_id','=',$e->id)->delete();
    }
    $data = \DB::table('support_time_entries')->where('task_id','=',$id)->delete();
}    

function defaultRole(){
    if(\Entrust::hasRole(DEFAULT_ROLE))
        return 1;
    else
        return 0;
}

function getSubTaskRating($task_id,$user_id,$only = 0){
    $task = \App\Task::find($task_id);
    $sub_tasks = $task->SubTask->pluck('id')->all();
    $rating = \App\SubTaskRating::where('user_id','=',$user_id)->whereIn('sub_task_id',$sub_tasks)->avg('rating');
    if(!$only)
        return getRatingStar($rating);
    else
        return round(($rating*2),0)/2;
}

function getRatingStar($rating,$only = 0){
    $rating = round($rating * 2,0) / 2;
    $full_star = floor($rating);
    $half_star = $rating - $full_star;
    $star = '<div>';
    for($i = 1; $i <= $full_star; $i++)
        $star .= '<i class="fa fa-lg fa-star icon rating-star" ></i>';

    if($half_star)
        $star .= '<i class="fa fa-lg fa-star-half icon rating-star" ></i>';
    $star .= '</div>';

    if(!$only)
        return $star;
    else
        return ($rating) ? $rating : '';
}

function getTaxSubTaskRating($task_id,$user_id,$only = 0){
    $task = \App\TaxTask::find($task_id);
    $sub_tasks = $task->SubTask->pluck('id')->all();
    $rating = \App\TaxSubTaskRating::where('user_id','=',$user_id)->whereIn('tax_sub_task_id',$sub_tasks)->avg('rating');
    if(!$only)
        return getTaxRatingStar($rating);
    else
        return round(($rating*2),0)/2;
}

function getTaxRatingStar($rating,$only = 0){
    $rating = round($rating * 2,0) / 2;
    $full_star = floor($rating);
    $half_star = $rating - $full_star;
    $star = '<div>';
    for($i = 1; $i <= $full_star; $i++)
        $star .= '<i class="fa fa-lg fa-star icon rating-star" ></i>';

    if($half_star)
        $star .= '<i class="fa fa-lg fa-star-half icon rating-star" ></i>';
    $star .= '</div>';

    if(!$only)
        return $star;
    else
        return ($rating) ? $rating : '';
}
function timeAgo($time_ago){
    $time_ago = strtotime($time_ago);
    $cur_time = strtotime(date('Y-m-d H:i:s'));
    $time_elapsed   = $cur_time - $time_ago;
    $seconds    = $time_elapsed ;
    $minutes    = round($time_elapsed / 60 );
    $hours      = round($time_elapsed / 3600);
    $days       = round($time_elapsed / 86400 );
    $weeks      = round($time_elapsed / 604800);
    $months     = round($time_elapsed / 2600640 );
    $years      = round($time_elapsed / 31207680 );
    if($seconds <= 60){
        echo "$seconds seconds ago";
    }
    else if($minutes <=60){
        if($minutes==1){
            echo "one minute ago";
        }
        else{
            echo "$minutes minutes ago";
        }
    }
    else if($hours <=24){
        if($hours==1){
            echo "an hour ago";
        }else{
            echo "$hours hours ago";
        }
    }
    else if($days <= 7){
        if($days==1){
            echo "yesterday";
        }else{
            echo "$days days ago";
        }
    }
    else if($weeks <= 4.3){
        if($weeks==1){
            echo "a week ago";
        }else{
            echo "$weeks weeks ago";
        }
    }
    else if($months <=12){
        if($months==1){
            echo "a month ago";
        }else{
            echo "$months months ago";
        }
    }
    else{
        if($years==1){
            echo "one year ago";
        }else{
            echo "$years years ago";
        }
    }
}

function getDateDiff($date){
    $difference = date('z',strtotime($date)) - date('z') + 1;
    if($difference == 0)
        return trans('messages.today');
    elseif($difference == 1)
        return trans('messages.tomorrow');
    elseif($difference == -1)
        return trans('messages.yesterday');
    else
        return 0;
}

function daySuffix($num){
    $num = $num % 100;
    if($num < 11 || $num > 13){
         switch($num % 10){
            case 1: return 'st';
            case 2: return 'nd';
            case 3: return 'rd';
        }
    }
    return 'th';
}

function verifyPurchase($purchase_code = ''){
    $purchase_code = ($purchase_code != '') ? $purchase_code : config('code.purchase_code');
    $url = config('constant.path.verifier')."verifier";
    $postData = array(
        'purchase_code' => $purchase_code,
        'install_url' => \Request::url()
    );
    return postCurl($url,$postData);
}

function is_connected()
{
    $connected = @fsockopen("uk.unison.crm", 80); 
    if ($connected){
        $is_conn = true;
        fclose($connected);
    }else{
        $is_conn = false;
    }
    return $is_conn;
}

function installPurchase($purchase_code,$envato_username,$email = ''){
    $url = config('constant.path.verifier')."installer";
    $postData = array(
        'envato_username' => $envato_username,
        'purchase_code' => $purchase_code,
        'product_code' => config('constant.item_code'),
        'email' => $email,
        'api_version' => '2',
        'install_url' => \Request::url()
    );
    return postCurl($url,$postData);
}

function complete($purchase_code){
    $url = config('constant.path.verifier')."activate";
    $postData = array(
        'purchase_code' => $purchase_code,
        'install_url' => \Request::url()
    );
    return postCurl($url,$postData);
}

function releaseLicense(){
    $purchase_code = config('code.purchase_code');
    $url = config('constant.path.verifier')."license-release";
    $postData = array(
        'purchase_code' => $purchase_code,
        'install_url' => \Request::url()
    );
    return postCurl($url,$postData);
}

function getUpdate(){
    $url = config('constant.path.verifier')."update";
    $postData = array(
        'purchase_code' => config('code.purchase_code'),
        'build' => config('code.build'),
        'install_url' => \Request::url()
    );
    return postCurl($url,$postData);
}

function write2Config($data,$file){
    $filename = base_path().'/config/'.$file.'.php';
    File::put($filename,var_export($data, true));
    File::prepend($filename,'<?php return ');
    File::append($filename, ';');
}

function validateIp(){

    $ip = \Request::getClientIp();

    $wl_ips = \App\IpFilter::all();
    $allowedIps = array();
    foreach($wl_ips as $wl_ip){
        if($wl_ip->end)
            $allowedIps[] = $wl_ip->start.'-'.$wl_ip->end;
        else
            $allowedIps[] = $wl_ip->start;
    }

    foreach ($allowedIps as $allowedIp) 
    {
        if (strpos($allowedIp, '*')) 
        {
            $range = [ 
                str_replace('*', '0', $allowedIp),
                str_replace('*', '255', $allowedIp)
            ];
            if(ipExistsInRange($range, $ip)) return true;
        } 
        else if(strpos($allowedIp, '-'))
        {
            $range = explode('-', str_replace(' ', '', $allowedIp));
            if(ipExistsInRange($range, $ip)) return true;
        }
        else 
        {
            if (ip2long($allowedIp) === ip2long($ip)) return true;
        }
    }
    return false;
}

function ipExistsInRange(array $range, $ip)
{
    if (ip2long($ip) >= ip2long($range[0]) && ip2long($ip) <= ip2long($range[1])) 
        return true;
    return false;
}

function postCurl($url,$postData){
    $ch = curl_init($url);
    curl_setopt_array($ch, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $postData
    ));
    $data = curl_exec($ch);
    $gresponse = json_decode($data,true);
    return $gresponse;
}

function getStatusTitle($id){
    $status = \App\TaxTaskStatus::find($id);
    return $status->name;
}

function getAvatar($id, $size = 60){
    $user = \App\User::find($id);
    $profile = $user->Profile;
    $name = $user->full_name;
    $tooltip = $name;
    if(isset($profile->avatar))
        return '<img src="/'.config('constant.upload_path.avatar').$profile->avatar.'" class="img-circle" style="width:'.$size.'px";" alt="User avatar" data-toggle="tooltip" title="'.$tooltip.'">';
    else 
        return '<p class="textAvatar" data-toggle="tooltip" title="'.$tooltip.'" data-image-size="'.$size.'">'.$name.'</p>';
}
function getClientAvatar($id, $size = 60){
    $user = \App\CustomClient::find($id);
    $profile = $user->ClientProfile;
    $name = $user->full_name;
    $tooltip = $name;
    if(isset($profile->avatar))
        return '<img src="/'.config('constant.upload_path.client_avatar').$profile->avatar.'" class="img-circle" style="width:'.$size.'px; border: 1px solid #ddd; height:'.$size.'px;" alt="Client avatar" data-toggle="tooltip" title="'.$tooltip.'">';
    else 
        return '<p class="textAvatar" data-toggle="tooltip" title="'.$tooltip.'" data-image-size="'.$size.'">'.$name.'</p>';
}

function getReviewerInTask($task_id){
    
    $records = \DB::table('account_task_user_review')->where('task_id',$task_id)->get();

    if($records && count($records)){
            return true;
    }
      
    return false;
}
function getReviewerRequiredInTask($task_id){
    
    $records = \DB::table('account_task_user_review')->where('task_id',$task_id)->where('review_require',1)->get();

    if($records && count($records)){
            return true;
    }
      
    return false;
}
function getUserChecklistsAccessInAccountTask($id, $stageTitle = 'Under Process'){
    $userid = \Auth::user()->id;
    switch($stageTitle){
        case  'Under Process':
            $records = \DB::table('task_user')->where('task_id',$id)->where('user_id',$userid)->get();
            if(count($records)){
                return TRUE;
            }
        break;
        case  'Under Review':
            $records = \DB::table('account_task_user_review')->where('task_id',$id)->where('user_id',$userid)->get();
            if(count($records)){
                return TRUE;
            }
        break;
    }
    return FALSE;
}

function getMode(){
    return config('code.mode');
}

?>
