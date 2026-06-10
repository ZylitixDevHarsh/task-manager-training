<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class PastManualEntryRequest extends FormRequest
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
        $task = $this->route('pastmanualentry');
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
                    'client_id' => 'required',
                    'subclient_id' => 'required',
                    'task_category_id' => 'required',
                    'start_date' => 'required',
                    'billed'=>'required',
                    'user_id' => 'required',
                    'description' => 'required'
                ];
            }
            case 'PUT':
            case 'PATCH':
            {
                return [
                    'title' => 'required',
                    'client_id' => 'required',
                    'subclient_id' => 'required',
                    'task_category_id' => 'required',
                    'start_date' => 'required',
                    'billed'=>'required',
                    'user_id' => 'required',
                    'description' => 'required'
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
            'start_date' => trans('messages.start').' '.trans('messages.date'),
            'billed' => trans('messages.billed'),
            'user_id' => trans('messages.user'),
            'description' => trans('messages.description')
        ];

    }
}
