<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class ClientFeedbackRequest extends FormRequest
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
        $task = $this->route('client-feedback');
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
                    'user_id' => 'required',
                    'feedback_mode' => 'required',
                    'feedback_taken_by'=>'required',
                    'client_response'=>'required',
                    'feed_back_period_start'=>'required',
                    'feed_back_period_end'=>'required',
                    'feedback_date'=>'required'
                ];
            }
            case 'PUT':
            case 'PATCH':
            {
                return [
                    'client_id' => 'required',
                    'user_id' => 'required',
                    'feedback_mode' => 'required',
                    'feedback_taken_by'=>'required',
                    'client_response'=>'required',
                    'feed_back_period_start'=>'required',
                    'feed_back_period_end'=>'required',
                    'feedback_date'=>'required'
                ];
            }
            default:break;
        }
    }

    public function attributes()
    {
        return[
            'client_id' => trans('messages.client'),
            'user_id' => trans('messages.user'),
            'feed_back_type' => 'Feedback Type',
            'feedback_mode' => 'Feedback Mode',
            'feedback' => 'Feedback ',
            'feedback_description' => 'Description ',
            'feedback_taken_by'=>'Feedback Taken By',
            'client_response'=>'Client`s response received',
            'feed_back_period_start'=>'Feedback period start date',
            'feed_back_period_end'=>'Feedback period end date',
            'feedback_date'=>'Feedback date'
        ];

    }
}
