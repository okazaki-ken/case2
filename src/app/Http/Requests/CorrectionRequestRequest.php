<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\carbon;

class CorrectionRequestRequest extends FormRequest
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
        return [
            'clock_in'  => ['required', 'date_format:H:i'],
            'clock_out' => ['required', 'date_format:H:i', 'after_or_equal:clock_in'],
            'remarks' => ['required'],

            'breaks' => ['array'],
            'breaks.*.break_start' => [
                'nullable',
                'date_format:H:i',
                'after_or_equal:clock_in',
                'before_or_equal:clock_out',
                'required_with:breaks.*.break_end',
            ],
            'breaks.*.break_end' => [
                'nullable',
                'date_format:H:i',
                'required_with:breaks.*.break_start',
                'after_or_equal:breaks.*.break_start',
                'before_or_equal:clock_out'
            ],
        ];
    }

    public function messages(){
        
        return [
            'clock_out.after_or_equal' =>'出勤時間もしくは退勤時間が不適切な値です',
            'breaks.*.break_start.before_or_equal' => '休憩時間が不適切な値です',
            'breaks.*.break_start.after_or_equal'  => '休憩時間が不適切な値です',

            'breaks.*.break_end.after_or_equal'   => '休憩時間もしくは退勤時間が不適切な値です',
            'breaks.*.break_end.before_or_equal'  => '休憩時間もしくは退勤時間が不適切な値です',
            'remarks.required' => '備考を記入してください',

            //テストケースにエラー指示なしのため、空文字で表示
            'clock_in.required'     => '',
            'clock_in.date_format' => '',
            'clock_out.required'     => '',
            'clock_out.date_format' => '',
            'breaks.array' => '',
            'breaks.*.break_start.date_format' => '',
            'breaks.*.break_start.required_with' => '',
            'breaks.*.break_end.date_format' => '',
            'breaks.*.break_end.required_with' => '',            
        ];
    }
    
}
