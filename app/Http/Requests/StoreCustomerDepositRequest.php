<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerDepositRequest extends FormRequest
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
            'branch' => 'required',
            'company' => 'required',
            'control_no' => 'required|integer',
            'receipt_no' => 'required',
            'customer_name' => 'required',
            'customer_address' => 'required',
            'customer_contact_no' => 'required',
            'model_file_name' => 'required',
            'amount' => 'required|numeric|min:1',
            'address' => 'required',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'amount' => $this->amount !== null
                ? str_replace(',', '', $this->amount)
                : null,
            'model_file_name' => $this->model_file_id !== null ? $this->model_file_name : null
        ]);
    }

    public function messages()
    {
        return [
            'branch.required' => 'is required',
            'company.required' => 'is required',
            'control_no.required' => 'is required',
            'control_no.integer' => 'is required',
            'receipt_no.required' => 'is required',
            'customer_name.required' => 'is required',
            'customer_address.required' => 'is required',
            'customer_contact_no.required' => 'is required',
            'model_file_name.required' => 'is invalid',
            'amount.required' => 'is required',
            'amount.numeric'  => 'is invalid',
            'amount.min'      => 'is required',
            'address.required' => 'is required',
        ];
    }

    
}
