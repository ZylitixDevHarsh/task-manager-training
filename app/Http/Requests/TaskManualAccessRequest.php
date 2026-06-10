<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class TaskManualAccessRequest extends FormRequest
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
        $manualtask = $this->route('manualtask');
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
                    'start_time' => 'required',
                    'end_time' => 'required',
                    'entries_start_date' => 'required',
                    'entries_end_date' => 'required'
                ];
            }
            case 'PUT':
            case 'PATCH':
            {
                return [
                    'start_time' => 'required',
                    'end_time' => 'required',
                    'entries_start_date' => 'required',
                    'entries_end_date' => 'required'
                ];
            }
            default:break;
        }
    }

    public function attributes()
    {
        return[
            'start_time' => 'Start DateTime',
            'end_time' => 'End DateTime'
        ];

    }
}
