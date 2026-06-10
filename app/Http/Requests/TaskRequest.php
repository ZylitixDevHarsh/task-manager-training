<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $task = $this->route('task');
        switch($this->method())
        {
            case 'GET':
            case 'DELETE':
            {
                return [];
            }
            case 'POST':
            {
                return [
                    'title' => 'required',
                    'user_id' => 'required',
                    'task_category_id' => 'required',
                    'task_priority_id' => 'required',
                    'receive_date' => 'required|date_format:m-d-Y',
                    'due_date' => 'required|date_format:m-d-Y',
                    'period_start_date' => 'required|date_format:m-d-Y',
                    'period_end_date' => 'required|date_format:m-d-Y',
                    'client_id' => 'required',
                    'description' => 'required',
                    'billed'=>'required',
                    'subclient_id' => 'required',
                    'no_transaction'=>'required|numeric|min:1'
                ];
            }
            case 'PUT':
            case 'PATCH':
            {
                return [
                    'title' => 'required',
                    'user_id' => 'required',
                    'task_category_id' => 'required',
                    'task_priority_id' => 'required',
                    'receive_date' => 'required|date_format:m-d-Y',
                    'period_start_date' => 'required|date_format:m-d-Y',
                    'period_end_date' => 'required|date_format:m-d-Y',
                    'due_date' => 'required|date_format:m-d-Y',
                    'client_id' => 'required',
                    'description' => 'required',
                    'billed'=>'required',
                    'subclient_id' => 'required',
                    'no_transaction'=>'required|numeric|min:1'
                ];
            }
            default:break;
        }
    }

    public function attributes()
    {
        return[
            'user_id' => trans('messages.user'),
            'receive_date' => trans('messages.receive').' '.trans('messages.date'),
            'task_category_id' => trans('messages.task').' '.trans('messages.category'),
            'task_priority_id' => trans('messages.task').' '.trans('messages.priority'),
            'task_status_id' => trans('messages.task').' '.trans('messages.status'),
            'client_id' => trans('messages.client'),
            'subclient_id' => trans('messages.sub').' '.trans('messages.client'),
            'period_start_date' => trans('messages.period').' '.trans('messages.start').' '.trans('messages.date'),
            'description' => trans('messages.description'),
            'period_end_date' => trans('messages.period').' '.trans('messages.end').' '.trans('messages.date'),
            'no_transaction'=>'No transaction more then 0'
        ];

    }
}
