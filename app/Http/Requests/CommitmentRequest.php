<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class CommitmentRequest extends FormRequest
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
        $task = $this->route('commitment');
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
                    'year' => 'required',
                    'client_id' => 'required',
                    'commited' => 'required',
                ];
            }
            case 'PUT':
            case 'PATCH':
            {
                return [
                    'year' => 'required',
                    'client_id' => 'required',
                    'commited' => 'required',
                ];
            }
            default:break;
        }
    }

    public function attributes()
    {
        return[
            'year' => 'Year',
            'commited' => 'Commitment Tax',
            'client_id' => trans('messages.client'),
        ];

    }
}
