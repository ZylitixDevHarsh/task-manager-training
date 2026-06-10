<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class SupportTaskRequest extends FormRequest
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
        $task = $this->route('support-task');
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
                    'description' => 'required',
                   
                ];
            }
            case 'PUT':
            case 'PATCH':
            {
                return [
                    'title' => 'required',
                    'description' => 'required',
                    
                ];
            }
            default:break;
        }
    }

    public function attributes()
    {
        return[
            'title' => 'required',
            'description' => trans('messages.description'),
          
             ];

    }
}
