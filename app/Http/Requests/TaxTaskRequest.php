<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class TaxTaskRequest extends FormRequest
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
        $task = $this->route('taxtask');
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
                    'user_id' => 'required',
                    'review_user_id' => 'required',
                    'task_category_id' => 'required',
                    'task_priority_id' => 'required',
                    'receive_date' => 'required|date_format:m-d-Y',
                    'due_date' => 'required|date_format:m-d-Y',
                    'client_id' => 'required',
                    'taskYear' => 'required',
                    'description' => 'required',
                    'subclient_id' => 'required'
                ];
            }
            case 'PUT':
            case 'PATCH':
            {
                return [
                    'user_id' => 'required',
                    'review_user_id' => 'required',
                    'task_category_id' => 'required',
                    'task_priority_id' => 'required',
                    'receive_date' => 'required|date_format:m-d-Y',
                    'taskYear' => 'required',
                    'description' => 'required',
                    'due_date' => 'required|date_format:m-d-Y'
                ];
            }
            default:break;
        }
    }

    public function attributes()
    {
        return[
            'user_id' => trans('messages.preparer').' '.trans('messages.user'),
            'review_user_id' => trans('messages.reviewer').' '.trans('messages.user'),
            'receive_date' => trans('messages.receive').' '.trans('messages.date'),
            'task_category_id' => trans('messages.task').' '.trans('messages.category'),
            'task_priority_id' => trans('messages.task').' '.trans('messages.priority'),
            'task_status_id' => trans('messages.task').' '.trans('messages.status'),
            'client_id' => trans('messages.client'),
            'taskYear' => trans('messages.year'),
            'description' => trans('messages.description'),
            'subclient_id' => trans('messages.sub').' '.trans('messages.client')
        ];

    }
}
