<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Admin;
use Illuminate\Http\Exceptions\HttpResponseException;

use illuminate\Contracts\Validation\Validator;

class SubadminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
          'name' => 'required',
          'mobile' => 'required|numeric',
          'image' => 'image',
          'email' => 'required|email',
        ];
    }
    public function messages(){
        return[
            'name.required' => 'Name is required',
            'mobile.required' => 'Mobile is required',
            'mobile.numeric' => 'Valid mobile number required',
            'image.image' => 'Valid image is required',
            'email.required' => 'Email is required',
            'email.email' => 'Valid email is Required',


        ];
    
} 
   public function withValidtor($validator){
    $validator->after(function($validator){
        if($this->input('id') == ""){
            $subadminCount = Admin::where('email', $this->input('email'))->count();
            if($subadminCount > 0){
                $validator->errors()->add('email', 'Subadmin already exists!');

            }

        }

    });
   }

   protected function failedValidation(Validator $validator){
    throw new HttpResponseException(
        redirect()->back()->withErrors($validator)->withInput()
    );
   }
}