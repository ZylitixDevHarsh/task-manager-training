<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class SubClientRequest extends FormRequest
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
        $task = $this->route('subclient');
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
                    'name' => 'required',
                    'client_id' => 'required'
                ];
            }
            case 'PUT':
            case 'PATCH':
            {
                return [
                    'name' => 'required',
                    'client_id' => 'required'
                ];
            }
            default:break;
        }
    }

    public function attributes()
    {
        return[
            'name' => trans('messages.subclient'),
            'client_id' => trans('messages.client'),
        ];

    }
}
