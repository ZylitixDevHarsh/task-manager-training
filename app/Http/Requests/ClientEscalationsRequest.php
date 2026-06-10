<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class ClientEscalationsRequest extends FormRequest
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
        $task = $this->route('client-escalations');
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
                    'territory'=>'required',
                    'domain'=>'required',
                    'engagement'=>'required',
                    'client_id' => 'required',
                    'reason'=>'required',
                    'status'=>'required',
                    
                ];
            }
            case 'PUT':
            case 'PATCH':
            {
                return [
                    'territory'=>'required',
                    'domain'=>'required',
                    'engagement'=>'required',
                    'client_id' => 'required',
                    'reason'=>'required',
                    'status'=>'required',
                   
                ];
            }
            default:break;
        }
    }

    public function attributes()
    {
        return[
            'territory'=>'Select Territory !!',
            'domain'=>'Select Domain !!',
            'engagement'=>'Enter Engagement !!',
            'client_id' => trans('messages.client'),
            'reason'=>'Enter Reason !!',
            'status'=>'Select Status !!',
        ];

    }
}
