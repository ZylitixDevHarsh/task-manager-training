<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CustomClient;
use App\ClientProfile;
use App\SubClient;
use Validator;
use File;
use Image;
use Entrust;
use App\Notifications\ClientStatusChange;
use DB;

class ClientController extends Controller
{
    use BasicController;

    protected $form = 'client-form';

    public function index()
    {

        if (!Entrust::can('list-client')) {
            return redirect('/home')->withErrors(trans('messages.permission_denied'));
        }

        $data = [
            trans('messages.option'),
            trans('messages.company') . ' ' . trans('messages.name'),
            trans('messages.name'),
            trans('messages.username'),
            trans('messages.email'),
            'Territory Head',
            'Territory',
            trans('messages.service') . ' ' . trans('messages.type'),
            'SLA hours',
            trans('messages.manager'),
            'Assigned Users',
            trans('messages.added_date'),
            trans('messages.status'),
        ];

        $data = putCustomHeads($this->form, $data);

        $table_data['client-table'] = [
            'source' => 'client',
            'title' => 'Client List',
            'id' => 'client-table',
            'form' => 'client-filter-form',
            'data' => $data,
        ];

        $query = \App\User::with('profile')->whereHas('profile', function ($qry) {
            $qry->whereIn('designation_id', config('config.manager_designation_ids'));
        });
        $managers = $query->get()->pluck('full_name_with_designation', 'id')->all();

        $territoryHeadIds = getTerritoryHeadUserIds();
        $query = \App\User::whereIn('id', $territoryHeadIds);
        $territoryHeadUsers = $query->get()->pluck('full_name_with_designation', 'id')->all();

        $query = getAccessibleUser();
        $query = $query->where('status', 'Active');
        $users = $query->get()->pluck('full_name_with_designation', 'id')->all();
        $territory_location =  \App\Location::all()->pluck('name', 'id');
        //   $task_categories = \App\TaskCategory::whereNotIn('id',[14])->get()->pluck('name','id')->all();
        $task_categories = config('config.client_service_type');
        $assets = ['datatable'];
        $menu = 'client';
        return view('client.index', compact('table_data', 'assets', 'users', 'menu', 'managers', 'territory_location', 'territoryHeadUsers', 'task_categories'));
    }

    public function lists(Request $request)
    {
        if (!Entrust::can('list-client')) {
            return redirect('/home')->withErrors(trans('messages.permission_denied'));
        }

        $query = getAccessibleClient();

        if ($request->has('manager_id')) {
            $query->whereHas('clientprofile', function ($q) use ($request) {
                $q->whereIn('manager_id', $request->input('manager_id'));
            });
        }

        if ($request->has('territory_head_id')) {
            $query->whereHas('clientprofile', function ($q) use ($request) {
                $q->where('territory_head_id', $request->input('territory_head_id'));
            });
        }

        if ($request->has('service_type_id')) {
            $query->whereHas('clientprofile', function ($q) use ($request) {
                $q->where('service_type_id', $request->input('service_type_id'));
            });
        }

        if ($request->has('status')) {
            $query->whereIn('status', $request->input('status'));
        }

        if (\Auth::user()->Profile->Designation->Department->id != 1) {
            $query->whereHas('clientprofile.manager.profile.designation', function ($q) {
                $q->where('department_id', \Auth::user()->Profile->Designation->Department->id);
            });
        }

        $clients = $query->get();

        // $location = ($request->has('location_id')) ? \App\Location::whereIn('id',$request->input('location_id'))->get()->pluck('id')->all() : null;

        $col_ids = getCustomColId($this->form);
        $values = fetchCustomValues($this->form);
        $rows = [];

        foreach ($clients as $client) {
            $row = [];

            /*$user_role = '<ol>';
            foreach($user->roles as $role)
                $user_role .= '<li>'.toWord($role->name).'</li>';
            $user_role .= '</ol>';*/

            $user_list_2 = '';
            foreach ($client->clientassignuser as $user) {
                $user_list_2 .= '<li>' . $user->full_name . '</li> ';
            }
            $user_list = '<ol title="<ol>' . $user_list_2 . '</ol>" data-toggle="tooltip" data-html="true" >';
            $ij = 0;
            foreach ($client->clientassignuser as $user) {
                $user_list .= '<li>' . $user->full_name . '</li>';
                $ij++;
                if ($ij == 2) {
                    break;
                }
            }
            $user_list .= '</ol>';

            $client_status = '';
            if ($client->status == 'active') {
                $client_status = '<span class="label label-success">' . trans('messages.active') . '</span>';
            } elseif ($client->status == 'pending_activation') {
                $client_status = '<span class="label label-warning">' . trans('messages.pending_activation') . '</span>';
            } elseif ($client->status == 'pending_approval') {
                $client_status = '<span class="label label-info">' . trans('messages.pending_approval') . '</span>';
            } elseif ($client->status == 'banned') {
                $client_status = '<span class="label label-danger">In Active</span>';
            }

            //$user_location = getLocation($client->id);
            $territoryHeadUsers = \App\User::whereHas('profile', function ($qry1) {
                $qry1->whereIn('user_access_type', [1,2,3,4,5]);
            });
            $territoryHeadUsers->where('id', $client->ClientProfile->territory_head_id);

            $territoryLocation = $territoryHeadUsers->get()->pluck('profile.location_id')->all();
            $territoryHeadUsers = $territoryHeadUsers->get()->pluck('full_name_with_designation')->all();

            if (!empty($territoryLocation)) {
                $locations =  \App\Location::where('id', $territoryLocation)->first();
                $locations = $locations['name'];
            } else {
                $locations = '';
            }

            if ($client->ClientProfile->service_type_id == '0') {
                $task_categories = 'Tax-FT/HT';
            } elseif ($client->ClientProfile->service_type_id == '1') {
                $task_categories = 'Account';
            } elseif ($client->ClientProfile->service_type_id == '2') {
                $task_categories = 'F&A';
            } elseif ($client->ClientProfile->service_type_id == '3') {
                $task_categories = 'Audit';
            } elseif ($client->ClientProfile->service_type_id == '4') {
                $task_categories = 'Tax-AdHoc';
            } elseif ($client->ClientProfile->service_type_id == '5') {
                $task_categories = 'Practice Return';
            } elseif ($client->ClientProfile->service_type_id == '6') {
                $task_categories = 'Trial Job';
            } elseif ($client->ClientProfile->service_type_id == '7') {
                $task_categories = 'Virtual Admin';
            } else {
                $task_categories = '';
            }

            //if(!$location || ($user_location && in_array($user_location->location_id, $location))){
            $task_count = \App\Task::where('client_id', $client->id)->count();
            $task_count = $task_count + \App\TaxTask::where('client_id', $client->id)->count();

            $row = [
                '<div class="btn-group btn-group-xs">'
                    . '<a href="/client/' . $client->id . '" class="btn btn-xs btn-default"> 
                            <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="' . trans('messages.view') . '"></i>
                        </a> '

                    // Ban button with confirmation
                    . (
                        ($client->status == 'active' && Entrust::can('change-client-status'))
                        ? '<a href="#" class="btn btn-xs btn-default" 
                                    data-ajax="1" 
                                    data-extra="&client_id=' . $client->id . '&status=ban" 
                                    data-source="/change-client-status" 
                                    onclick="if (!confirm(\'Are you sure ' . trans('messages.ban') . ' ' . trans('messages.client') . '?\')) { event.stopImmediatePropagation(); return false; }">
                                    <i class="fa fa-ban" data-toggle="tooltip" title="' . trans('messages.ban') . ' ' . trans('messages.client') . '"></i>
                            </a>'
                        : ''
                    )
                    // Reactivate button
                    . (
                        ($client->status == 'banned' && Entrust::can('change-client-status'))
                        ? '<a href="#" class="btn btn-xs btn-default" 
                                    data-ajax="1" 
                                    data-extra="&client_id=' . $client->id . '&status=active" 
                                    data-source="/change-client-status" 
                                    onclick="if (!confirm(\'Are you sure ' . trans('messages.activate') . ' ' . trans('messages.client') . '?\')) { event.stopImmediatePropagation(); return false; }">
                                    <i class="fa fa-check" data-toggle="tooltip" title="' . trans('messages.activate') . ' ' . trans('messages.client') . '"></i>
                            </a>'
                        : ''
                    )

                    // Approve button
                    . (
                        ($client->status == 'pending_approval' && Entrust::can('change-client-status'))
                        ? '<a href="#" class="btn btn-xs btn-default" 
                                    data-ajax="1" 
                                    data-extra="&client_id=' . $client->id . '&status=approve" 
                                    data-source="/change-client-status">
                                    <i class="fa fa-check" data-toggle="tooltip" title="' . trans('messages.approve') . ' ' . trans('messages.client') . '"></i>
                            </a>'
                        : ''
                    )

                    // Assign user modal
                    . (
                        Entrust::can('manage-all-client')
                        ? '<a href="#" data-href="/client/assign-user/' . $client->id . '" 
                                    class="btn btn-xs btn-default" 
                                    data-toggle="modal" 
                                    data-target="#myModal">
                                    <i class="fa fa-user" data-toggle="tooltip" title="Assign ' . trans('messages.user') . '"></i>
                            </a> '
                        : ''
                    )

                    // Delete form (assuming this outputs a full form)
                    . (
                        Entrust::can('delete-client')
                        ? delete_form(['client.destroy',$client->id])
                        : ''
                    )
                . '</div>',

                $client->ClientProfile->title . ' :: ' . $task_count,
                $client->ClientProfile->first_name . ' ' . $client->ClientProfile->last_name,
                $client->username . ' ' . (($client->is_hidden) ? '<span class="label label-danger">' . trans('messages.default') . '</span>' : ''),
                $client->email,
                $territoryHeadUsers,
                $locations,
                $task_categories,
                $client->ClientProfile->sla_hours,
                getAvatar($client->ClientProfile->Manager->id, 20),
                $user_list,
                showDate($client->created_at),
                $client_status,
            ];
            $id = $client->id;

            foreach ($col_ids as $col_id) {
                array_push($row, $values[$id][$col_id] ?? '');
            }
            $rows[] = $row;
            //}
        }
        $list['aaData'] = $rows;
        return json_encode($list);
    }

    public function assignUser(Request $request, $id)
    {
        $client_id = $id;
        $client = \App\CustomClient::find($id);

        $assigned_user = [];
        $assigned_user_name = [];
        foreach ($client->clientassignuser as $user) {
            $assigned_user_name[] = $user->full_name_with_designation;
            $assigned_user[] = $user->id;
        }
        $query = getAccessibleUser();
        $query = $query->where('status', 'Active');
        $users = $query->get()->pluck('full_name_with_designation', 'id')->all();
        $users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;
        $client_query = \App\ClientProfile::where('client_user_id', $client->id)->first();
        $client_name = $client_query['first_name'] . ' ' . $client_query['last_name'] . ' ( ' . $client_query['title'] . ' )';

        return view('client.assignUser', compact('users', 'assigned_user', 'client_name', 'client_id', 'assigned_user_name'));
    }
    public function assignUserUpdate(Request $request)
    {

        $client = $request->input('client_id');
        $assign_user = $request->input('assign_user_id');

        $data = \DB::select('select user_id from  client_user where client_id=' . $client);
        $user_id = [];
        if (count($data) > 0) {
            \DB::delete('delete from client_user where client_id=' . $client);
            for ($i = 0; $i < count($assign_user); $i++) {
                $user_id = $assign_user[$i];
                \DB::insert('insert into client_user (client_id,user_id) values(?,?)', [$client,$user_id]);
            }
        } else {
            for ($i = 0; $i < count($assign_user); $i++) {
                $user_id = $assign_user[$i];
                \DB::insert('insert into client_user (client_id,user_id) values(?,?)', [$client,$user_id]);
            }
        }
        //\DB::table('client_user')->insert($values);

        if ($request->has('ajax_submit')) {
            $response = ['message' => 'User Assigned Sucess ', 'status' => 'success'];
            return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
        }
        return redirect()->back()->withSuccess(' Assigned User ' . trans('messages.updated'));
    }

    public function show(CustomClient $client)
    {

        if (!Entrust::can('update-client')) {
            return redirect('/home')->withErrors(trans('messages.permission_denied'));
        }

        if (\Auth::user()->Profile->Designation->Department->id != 1) {
            if ($client->ClientProfile->Manager->Profile->Designation->Department->id != \Auth::user()->Profile->Designation->Department->id) {
                return redirect('/home')->withErrors(trans('messages.permission_denied'));
            }
        }

        $subclients = \App\SubClient::where('client_id', $client->id)->get();

        foreach ($subclients as $sub_client) {
            $subclients_task = \App\Task::where('subclient_id', $sub_client->id)->count();
            $subclients_taskCount = $subclients_task +  \App\TaxTask::where('subclient_id', $sub_client->id)->count();
            $counts[] = $subclients_taskCount;
        }

        $query = \App\User::with('profile')->whereHas('profile', function ($qry) {
            $qry->whereIn('designation_id', ['1']);
        });
        $managers = $query->get()->pluck('full_name_with_designation', 'id')->all();
        $option_clients = $query = \App\CustomClient::where('id', $client->id)->get()->pluck('full_name_with_company', 'id')->all();
        $client_id = $client->id;
        $custom_social_field_values = getCustomFieldValues('client-social-form', $client->id);
        $custom_register_field_values = getCustomFieldValues('client-registration-form', $client->id);
        $templates = \App\Template::whereCategory('client')->pluck('name', 'id')->all();
        $assets = ['summernote'];
        $menu = 'client';

        $query = \App\User::with('profile')->whereHas('profile', function ($qry) {
            $qry->whereIn('designation_id', config('config.manager_designation_ids'));
        });

        $managers = $query->get()->pluck('full_name_with_designation', 'id')->all();
        $option_clients = $query = \App\CustomClient::where('id', $client->id)->get()->pluck('full_name_with_company', 'id')->all();
        $client_id = $client->id;
        $custom_social_field_values = getCustomFieldValues('client-social-form', $client->id);
        $custom_register_field_values = getCustomFieldValues('client-registration-form', $client->id);
        $templates = \App\Template::whereCategory('client')->pluck('name', 'id')->all();
        $assets = ['summernote','daterangepicker','calendar'];
        $menu = 'client';

        $territoryHeadIds = getTerritoryHeadUserIds();
        $query = \App\User::whereIn('id', $territoryHeadIds);
        $territoryHeadUsers = $query->get()->pluck('full_name_with_designation', 'id')->all();

        $assigned_user_name = [];
        $assigned_user = [];
        foreach ($client->clientassignuser as $user) {
            $assigned_user_name[] = $user->full_name_with_designation;
            $assigned_user[] = $user->id;

        }
        $task_categories = config('config.client_service_type');
        $query = getAccessibleUser();
        $query = $query->where('status', 'Active');
        $users = $query->get()->pluck('full_name_with_designation', 'id')->all();
        $users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;

        return view('client.show', compact('task_categories', 'territoryHeadUsers', 'client', 'assigned_user_name', 'assigned_user', 'users', 'managers', 'assets', 'custom_social_field_values', 'custom_register_field_values', 'templates', 'menu', 'option_clients', 'client_id', 'subclients', 'counts'));
    }

    public function changeStatus(Request $request)
    {

        $client_id = $request->input('client_id');
        $status = $request->input('status');

        $client = \App\CustomClient::find($client_id);
        if (!$client) {
            return redirect('/client')->withErrors(trans('messages.invalid_link'));
        }

        if (!Entrust::can('change-client-status')) {
            if ($request->has('ajax_submit')) {
                $response = ['message' => trans('messages.permission_denied'), 'status' => 'error'];
                return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
            }
            return redirect()->back()->withErrors(trans('messages.permission_denied'));
        }

        if ($status == 'ban' && $client->status != 'active') {
            return redirect('/client')->withErrors(trans('messages.invalid_link'));
        } elseif ($status == 'approve' && $client->status != 'pending_approval') {
            return redirect('/client')->withErrors(trans('messages.invalid_link'));
        } elseif ($status == 'active' && $client->status != 'banned') {
            return redirect('/client')->withErrors(trans('messages.invalid_link'));
        }

        if ($status == 'ban') {
            $client->status = 'banned';
        } elseif ($status == 'approve' || $status == 'active') {
            $client->status  = 'active';
        }

        $client->save();
        // $client->notify(new ClientStatusChange($client));

        if ($request->has('ajax_submit')) {
            $response = ['message' => trans('messages.status') . ' ' . trans('messages.updated'), 'status' => 'success'];
            return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
        }
        return redirect()->back()->withSuccess(trans('messages.status') . ' ' . trans('messages.updated'));
    }

    public function avatar(Request $request, $id)
    {

        if (!Entrust::can('update-client') || !$this->clientAccessible(\Auth::user()->id)) {
            return redirect('/client')->withErrors(trans('messages.permission_denied'));
        }

        $client = \App\CustomClient::find($id);

        if (!$client) {
            return redirect('/client')->withErrors(trans('messages.invalid_link'));
        }

        $profile = $client->ClientProfile;

        $validation = Validator::make($request->all(), [
            'avatar' => 'image',
        ]);

        if ($validation->fails()) {
            if ($request->has('ajax_submit')) {
                $response = ['message' => $validation->messages()->first(), 'status' => 'error'];
                return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
            }

            return redirect()->back()->withErrors($validation->messages()->first());
        }

        $filename = uniqid();

        if ($request->hasFile('avatar') && $request->input('remove_avatar') != 1) {
            if (File::exists(config('constant.upload_path.client_avatar') . config('config.avatar'))) {
                File::delete(config('constant.upload_path.client_avatar') . config('config.avatar'));
            }
            $extension = $request->file('avatar')->getClientOriginalExtension();
            $file = $request->file('avatar')->move(config('constant.upload_path.client_avatar'), $filename . "." . $extension);
            $img = Image::make(config('constant.upload_path.client_avatar') . $filename . "." . $extension);
            $img->resize(200, null, function ($constraint) {
                $constraint->aspectRatio();
            });
            $img->save(config('constant.upload_path.client_avatar') . $filename . "." . $extension);
            $profile->avatar = $filename . "." . $extension;
        } elseif ($request->input('remove_avatar') == 1) {
            if (File::exists(config('constant.upload_path.client_avatar') . config('config.avatar'))) {
                File::delete(config('constant.upload_path.client_avatar') . config('config.avatar'));
            }
            $profile->avatar = null;
        }

        $profile->save();

        $this->logActivity(['module' => 'client_profile','activity' => 'activity_updated']);

        if ($request->has('ajax_submit')) {
            $response = ['message' => trans('messages.profile') . ' ' . trans('messages.updated'), 'status' => 'success'];
            return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
        }
        return redirect()->back()->withSuccess(trans('messages.profile') . ' ' . trans('messages.updated'));
    }

    public function profileUpdate(Request $request, $id)
    {

        //if(!Entrust::can('update-client') || !$this->clientAccessible(\Auth::user()->id))
        //   return redirect('/home')->withErrors(trans('messages.permission_denied'));

        $client = \App\CustomClient::find($id);

        if (!$client) {
            return redirect('/client')->withErrors(trans('messages.invalid_link'));
        }

        $profile = $client->ClientProfile;
        $profile['title'] = $request->input('companyname');
        $profile->fill($request->all());
        $profile->manager_id = $request->input('manager_id');

        if ($request->has('sla_hours')) {
            $sla_hours = $request->input('sla_hours');
        } else {

            $sla_hours = 0;
        }
        $profile->service_type_id = $request->input('task_category_id');
        $profile->sla_hours = $sla_hours;
        $profile->address_line_1 = $request->input('address_1');
        $profile->address_line_2 = $request->input('address_2');
        $profile->territory_head_id = ($request->has('territory_head_id') || $request->input('territory_head_id') != '') ? $request->input('territory_head_id') : null;
        $profile->save();
        $client->clientAssignUser()->sync(($request->input('assign_user_id')) ?: []);
        $redirect = $id;

        if ($request->has('ajax_submit')) {
            $response = ['message' => trans('messages.client') . ' ' . trans('messages.profile') . ' ' . trans('messages.updated'), 'status' => 'success', 'redirect' => $redirect];
            return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
        }
        return redirect()->back()->withSuccess(trans('messages.client') . ' ' . trans('messages.profile') . ' ' . trans('messages.updated'));
    }


    public function socialUpdate(Request $request, $id)
    {

        if (!Entrust::can('update-client') || !$this->clientAccessible(\Auth::user()->id)) {
            return redirect('/home')->withErrors(trans('messages.permission_denied'));
        }

        $validation = validateCustomField('client-social-form', $request);

        if ($validation->fails()) {
            if ($request->has('ajax_submit')) {
                $response = ['message' => $validation->messages()->first(), 'status' => 'error'];
                return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
            }
            return redirect()->back()->withInput()->withErrors($validation->messages());
        }

        $client = \App\CustomClient::find($id);

        if (!$client) {
            return redirect('/client')->withErrors(trans('messages.invalid_link'));
        }

        $profile = $client->ClientProfile;

        $data = $request->all();
        $profile->fill($data);
        $profile->save();
        storeCustomField('client-social-form', $client->id, $data);

        if ($request->has('ajax_submit')) {
            $response = ['message' => trans('messages.client') . ' ' . trans('messages.profile') . ' ' . trans('messages.updated'), 'status' => 'success'];
            return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
        }
        return redirect()->back()->withSuccess(trans('messages.client') . ' ' . trans('messages.profile') . ' ' . trans('messages.updated'));
    }

    public function customFieldUpdate(Request $request, $id)
    {

        if (!Entrust::can('update-client') || !$this->clientAccessible(\Auth::user()->id)) {
            return redirect('/home')->withErrors(trans('messages.permission_denied'));
        }

        $validation = validateCustomField('client-registration-form', $request);

        if ($validation->fails()) {
            if ($request->has('ajax_submit')) {
                $response = ['message' => $validation->messages()->first(), 'status' => 'error'];
                return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
            }
            return redirect()->back()->withInput()->withErrors($validation->messages());
        }

        $client = \App\CustomClient::find($id);

        if (!$client) {
            return redirect('/client')->withErrors(trans('messages.invalid_link'));
        }

        $data = $request->all();
        storeCustomField('client-registration-form', $client->id, $data);

        if ($request->has('ajax_submit')) {
            $response = ['message' => trans('messages.custom') . ' ' . trans('messages.field') . ' ' . trans('messages.updated'), 'status' => 'success'];
            return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
        }
        return redirect()->back()->withSuccess(trans('messages.custom') . ' ' . trans('messages.field') . ' ' . trans('messages.updated'));
    }

    public function email(Request $request, $id)
    {

        if (!Entrust::can('email-client') || (!Entrust::hasRole(DEFAULT_ROLE) && $user->hasRole(DEFAULT_ROLE))) {
            return redirect('/home')->withErrors(trans('messages.permission_denied'));
        }

        $validation = Validator::make($request->all(), [
            'subject' => 'required',
            'body' => 'required',
        ]);

        if ($validation->fails()) {
            if ($request->has('ajax_submit')) {
                $response = ['message' => $validation->messages()->first(), 'status' => 'error'];
                return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
            }
            return redirect()->back()->withErrors($validation->messages()->first());
        }

        $client = CustomClient::find($id);
        $mail['email'] = $client->email;
        $mail['subject'] = $request->input('subject');
        $body = $request->input('body');

        \Mail::send('emails.email', compact('body'), function ($message) use ($mail) {
            $message->to($mail['email'])->subject($mail['subject']);
        });
        $this->logEmail(['to' => $mail['email'],'subject' => $mail['subject'],'body' => $body]);

        $this->logActivity(['module' => 'client','unique_id' => $client->id,'activity' => 'activity_mail_sent']);
        if ($request->has('ajax_submit')) {
            $response = ['message' => trans('messages.mail') . ' ' . trans('messages.sent'), 'status' => 'success'];
            return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
        }
        return redirect()->back()->withSuccess(trans('messages.mail') . ' ' . trans('messages.sent'));
    }

    public function changePassword()
    {
        return view('customclient.change_password');
    }



    public function doChangePassword(Request $request)
    {
        if (!getMode()) {
            if ($request->has('ajax_submit')) {
                $response = ['message' => trans('messages.disable_message'), 'status' => 'error'];
                return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
            }
            return redirect()->back()->withErrors(trans('messages.disable_message'));
        }

        $credentials = $request->only(
            'new_password',
            'new_password_confirmation'
        );
        $validation_messages = [
            'password.regex' => trans('messages.password_alphanumeric'),
        ];

        $validation = Validator::make($request->all(), [
            'old_password' => 'required|valid_password',
            'new_password' => 'required|confirmed|different:old_password|min:6|regex:/^[a-zA-Z0-9_\.\-]*$/',
            'new_password_confirmation' => 'required|different:old_password|same:new_password'
        ], $validation_messages);

        if ($validation->fails()) {
            if ($request->has('ajax_submit')) {
                $response = ['message' => $validation->messages()->first(), 'status' => 'error'];
                return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
            }
            return redirect()->back()->withErrors($validation->messages()->first());
        }

        $user = \Auth::user();

        $user->password = bcrypt($credentials['new_password']);
        $user->save();
        if ($request->has('ajax_submit')) {
            $response = ['message' => trans('messages.password') . ' ' . trans('messages.changed'), 'status' => 'success'];
            return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
        }

        return redirect()->back()->withErrors(trans('messages.password') . ' ' . trans('messages.changed'));
    }

    public function forceChangePassword($client_id, Request $request)
    {
        if (!Entrust::can('reset-client-password')) {
            return redirect('/home')->withErrors(trans('messages.permission_denied'));
        }

        if ($client_id == \Auth::user()->id) {
            if ($request->has('ajax_submit')) {
                $response = ['message' => trans('messages.invalid_link'), 'status' => 'error'];
                return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
            }
            return redirect()->back()->withErrors(trans('messages.invalid_link'));
        }

        if (!getMode()) {
            if ($request->has('ajax_submit')) {
                $response = ['message' => trans('messages.disable_message'), 'status' => 'error'];
                return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
            }
            return redirect()->back()->withErrors(trans('messages.disable_message'));
        }

        $credentials = $request->only(
            'new_password',
            'new_password_confirmation'
        );

        $validation = Validator::make($request->all(), [
            'new_password' => 'required|confirmed|min:6',
            'new_password_confirmation' => 'required|same:new_password',
        ]);

        if ($validation->fails()) {
            if ($request->has('ajax_submit')) {
                $response = ['message' => $validation->messages()->first(), 'status' => 'error'];
                return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
            }
            return redirect()->back()->withErrors($validation->messages()->first());
        }

        $client = CustomClient::find($client_id);

        $client->password = bcrypt($credentials['new_password']);
        $client->save();
        if ($request->has('ajax_submit')) {
            $response = ['message' => trans('messages.password') . ' ' . trans('messages.changed'), 'status' => 'success'];
            return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
        }

        return redirect()->back()->withErrors(trans('messages.password') . ' ' . trans('messages.changed'));
    }

    public function destroy(CustomClient $client, Request $request)
    {

        /*if(!Entrust::can('delete-client') || !$this->clientAccessible(\Auth::user()->id) || \Auth::user()->is_hidden){
            if($request->has('ajax_submit')){
                $response = ['message' => trans('messages.permission_denied'), 'status' => 'error'];
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
          return redirect('/home')->withErrors(trans('messages.permission_denied'));
        }

        if($user->id == \Auth::user()->id){
            if($request->has('ajax_submit')){
                $response = ['message' => trans('messages.permission_denied'), 'status' => 'error'];
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect('/home')->withErrors(trans('message.unable_to_delete_yourself'));
        }*/

        deleteCustomField($this->form, $client->id);
        $this->logActivity(['module' => 'client','unique_id' => $client->id,'activity' => 'activity_deleted']);
        \DB::table('client_user')->where('client_id', $client->id)->delete();
        ClientProfile::where('client_user_id', $client->id)->delete();
        SubClient::where('client_id', $client->id)->delete();
        $client->delete();
        if ($request->has('ajax_submit')) {
            $response = ['message' => trans('messages.client') . ' ' . trans('messages.deleted'), 'status' => 'success'];
            return response()->json($response, 200, ['Access-Controll-Allow-Origin' => '*']);
        }
        return redirect('/home')->withSuccess(trans('messages.client') . ' ' . trans('messages.deleted'));
    }
}

