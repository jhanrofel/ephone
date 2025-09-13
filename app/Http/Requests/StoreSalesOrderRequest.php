<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSalesOrderRequest extends FormRequest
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
            'invoice_no' => 'required|string',
            'customer_address' => 'required|string',
            'mop' => 'required',
            'cc_terminal' => 'required_if:mop,2',
            'cc_bank' => 'required_if:mop,2',
            'cc_term' => 'required_if:mop,2',
            'charge_slip_no' => 'required_if:mop,2',
            'tp' => 'required_if:mop,4',
            'tp_term' => 'required_if:mop,4',
            'ti_code' => 'required_if:mop,5',
            'ti_model' => 'required_if:mop,5',
            'ti_color' => 'required_if:mop,5',
            'ti_amount' => 'required_if:mop,5',
        ];
    }

    public function messages()
    {
        return [
            'invoice_no.required' => 'is required',
            'customer_address.required' => 'is required',
            'mop.required' => 'is required',
            'cc_terminal.required_if' => 'is required',
            'cc_bank.required_if' => 'is required',
            'cc_term.required_if' => 'is required',
            'charge_slip_no.required_if' => 'is required',
            'tp.required_if' => 'is required',
            'tp_term.required_if' => 'is required',
            'ti_code.required_if' => 'is required',
            'ti_model.required_if' => 'is required',
            'ti_color.required_if' => 'is required',
            'ti_amount.required_if' => 'is required',
        ];
    }
}
