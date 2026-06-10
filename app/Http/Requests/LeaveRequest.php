<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class LeaveRequest extends FormRequest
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
                    'start_leave_date' => 'required|date_format:m-d-Y',
                    'end_leave_date' => 'required|date_format:m-d-Y',
                    'user_id' => 'required',
                    'leave_type' => 'required',
                    'description' => 'required'
                ];
            }
            case 'PUT':
            case 'PATCH':
            {
                return [
                    'title' => 'required',
                    'start_leave_date' => 'required|date_format:m-d-Y',
                    'end_leave_date' => 'required|date_format:m-d-Y',
                    'user_id' => 'required',
                    'leave_type' => 'required',
                    'description' => 'required'
                ];
            }
            default:break;
        }
    }

    public function attributes()
    {
        return[
            
            'title' => trans('messages.title'),
            'start_leave_date' => ' Start '.trans('messages.date'),
            'end_leave_date' => ' End '.trans('messages.date'),
            'user_id' => trans('messages.user'),
            'leave_type' => trans('messages.type'),
            'description' =>trans('messages.description')
        ];
    }
}
