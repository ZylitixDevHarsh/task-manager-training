<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class TaxPastManualEntryRequest extends FormRequest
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
        $task = $this->route('taxpastmanualentrystore');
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
                    'client_id' => 'required',
                    'subclient_id' => 'required',
                    'task_category_id' => 'required',
                    'taskYear' => 'required',
                    'user_id' => 'required',
                    'start_date' => 'required|date_format:m-d-Y',
                    'description' => 'required',
                ];
            }
            case 'PUT':
            case 'PATCH':
            {
                return [
                    'client_id' => 'required',
                    'subclient_id' => 'required',
                    'task_category_id' => 'required',
                    'taskYear' => 'required',
                    'user_id' => 'required',
                    'start_date' => 'required|date_format:m-d-Y',
                    'description' => 'required',
                ];
            }
            default:break;
        }
    }

    public function attributes()
    {
        return[
            'client_id' => trans('messages.client'),
            'subclient_id' => trans('messages.sub').' '.trans('messages.client'),
            'task_category_id' => trans('messages.task').' '.trans('messages.category'),
            'taskYear' => trans('messages.year'),
            'user_id' => trans('messages.preparer').' '.trans('messages.user'),
            'start_date' => trans('messages.start_date').' '.trans('messages.date'),
            'description' => trans('messages.description')
        ];

    }
}
