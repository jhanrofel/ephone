<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sales Order</h2>
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form id="sales-order-form" method="POST" action="{{ route('sales-order.store') }}">
                @csrf
                <input type="hidden" name="_method" value="POST" id="method-field">
                <input type="hidden" name="items_json" id="items_json" value="{{ old('items_json') }}">
                <div class="bg-white shadow sm:rounded-lg p-6 space-y-2">
                    <div class="grid grid-cols-12 gap-4">
                        <x-text-input label="Control Number" name="control_no" value="{{$controlNo}}"  colspan="2" required />
                        <div class="flex flex-col justify-end col-span-2">
                            <div class="flex gap-2">
                                <x-primary-button id="cn_prev">{{ __('<') }}</x-primary-button>
                                <x-primary-button id="cn_next" disabled>{{ __('>') }}</x-primary-button>
                            </div>
                        </div>
                        <x-text-input label="Invoice Number" name="invoice_no" colspan="3" value="" required />
                        <x-text-input label="Invoice Date" name="invoice_date" type="date" colspan="3" value="" required />
                    </div>
                    <div class="grid grid-cols-12 gap-4">
                        <input type="hidden" name="customer_id" id="customer_id">
                        <x-text-input label="Name" name="customer_name" colspan="4" datalist required />
                        <datalist id="customer_name_list">
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->name }}" data-id="{{ $customer->id }}" data-address="{{ $customer->address }}"></option>
                            @endforeach
                        </datalist>
                        <x-text-input label="Address" name="customer_address" colspan="6" readonly required />
                    </div>
                    <div class="grid grid-cols-12 gap-4">
                        <x-text-input label="Terms (Days)" name="terms" colspan="2" required />
                        <x-text-input label="Due Date" name="terms_due_date" type="date" colspan="4" required />
                        <x-select-input label="Mode of Payment" name="mop" :options="$mops" colspan="4" required />
                    </div>
                    <div class="grid grid-cols-12 gap-4">
                        <x-text-input label="Item Duration (Days)" name="terms" colspan="2" required />
                        <x-text-input label="Due Date" name="item_duration_due_date" type="date" colspan="4" required />
                        <x-select-input label="Deposit Amount" name="deposit_amount" :options="$branches" :selected="old('branch_id')" colspan="3" required />
                        <div class="flex flex-col justify-end col-span-2">
                            <div class="flex gap-2">
                                <x-primary-button id="search">{{ __('Search') }}</x-primary-button>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-12 gap-4">
                        <x-text-input label="Remarks" name="remarks" colspan="6" value="" required />
                        <x-select-input label="Branch" name="branch" :options="$branches" :selected="old('branch_id', Auth::user()->branch_id)" colspan="3" required />
                        <x-select-input label="Company" name="company" :options="$companies" :selected="old('company_id', Auth::user()->company_id)" colspan="3" required />
                    </div>
                </div>
                <div class="flex flex-row">
                    <div class="w-2/3">
                        <div class="bg-white shadow sm:rounded-lg p-6 my-2 mr-2 space-y-2">
                            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Item Details</h2>
                            <div class="grid grid-cols-12 gap-4">
                                <x-text-input label="Enter / Scan Code" name="item_code" colspan="9"/>
                                <x-text-input label="Qty" name="item_qty" colspan="3" value=1 class="text-right"/>
                            </div>
                            <table class="min-w-full divide-y divide-gray-200 border border-gray-300 rounded-md">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">#</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Item Code</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Description</th>
                                        <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Qty</th>
                                        <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Price</th>
                                        <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="list_item" class="bg-white divide-y divide-gray-200 text-sm text-gray-800">
                                    @for ($a=1; $a <= 10; $a++)
                                        <tr class="h-10" data-row="{{ $a }}">
                                            <td class="px-4 py-2 row-index"></td>
                                            <td class="px-4 py-2 list-item-code"></td>
                                            <td class="px-4 py-2 list-item-desc"></td>
                                            <td class="px-4 py-2 text-right list-item-qty"></td>
                                            <td class="px-4 py-2 text-right list-item-price"></td>
                                            <td class="px-4 py-2 text-right list-item-subtotal"></td>
                                            <td class="px-4 py-2 text-right list-item-cost hidden"></td>
                                            <td class="px-4 py-2 text-right list-item-id hidden"></td>
                                            <td class="px-4 py-2 text-right list-item-price-orig hidden"></td>
                                        </tr>
                                    @endfor
                                        <tr class="h-10">
                                            <td class="px-4 py-2"></td>
                                            <td class="px-4 py-2"></td>
                                            <td class="px-4 py-2 font-bold"></td>
                                            <td class="px-4 py-2 text-right"></td>
                                            <td id="total_amount_label" class="px-4 py-2 text-right font-semibold">TOTAL:</td>
                                            <td id="total_amount" class="px-4 py-2 text-right font-semibold">0:00</td>
                                        </tr>
                                </tbody>
                            </table>
                            <div class="flex justify-between">
                                <div class="flex justify-start space-x-2">
                                    <x-primary-submit-button id="save_btn">{{ __('Save') }}</x-primary-submit-button>
                                    <x-primary-submit-button id="update_btn" class="hidden">{{ __('Update') }}</x-primary-submit-button>
                                    <x-primary-button id="clear_btn">{{ __('Clear') }}</x-primary-submit-button>
                                </div>
                                <div class="flex justify-start space-x-2">
                                    <x-primary-submit-button>{{ __('Print Invoice') }}</x-primary-submit-button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3">
                        <div class="bg-white shadow sm:rounded-lg p-6 my-2 space-y-2">
                            <div class="grid grid-cols-12 gap-4">
                                <x-text-input label="Cash Receive" name="cash_receive" class="text-right" />
                            </div>
                        </div>
                        <div class="bg-white shadow sm:rounded-lg p-6 my-2 space-y-2">
                            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Credit Cards Payment</h2>
                            <div class="grid grid-cols-12 gap-4">
                                <x-select-input label="Terminal" name="cc_terminal" :options="$ccTerminals" disabled />
                                <x-select-input label="Bank" name="cc_bank" :options="$ccBanks" disabled />
                                <x-select-input label="Terms" name="cc_term" :options="$ccTerms" colspan="8" disabled />
                                <x-text-input label="%" name="bank_rate" colspan="4"  class="text-right" readonly />
                                <x-text-input label="Bank Rate Amount" name="bank_rate_amount" colspan="8"  class="text-right" readonly />
                                <x-text-input label="CWT Amount" name="cwt_amount" colspan="8"  class="text-right" readonly />
                                <x-text-input label="%" name="cwt_rate" colspan="4"  class="text-right" readonly />
                                <x-radio-group label="CWT Basis" name="cwt_basis" :options="['net' => 'Net', 'gross' => 'Gross', 'swiped' => 'Swiped']" />
                                <x-text-input label="CC Amount" name="cc_amount"  class="text-right" readonly />
                                <x-text-input label="Charge Slip No." name="charge_slip_no" />
                            </div>
                        </div>
                        <div class="bg-white shadow sm:rounded-lg p-6 my-2 space-y-2">
                            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Third Party Payment</h2>
                            <div class="grid grid-cols-12 gap-4">
                                <x-select-input label="Name" name="tp" :options="$thirdParties" disabled />
                                <x-select-input label="Terms" name="tp_term" colspan="8"  :options="$ccTerms" disabled />
                                <x-text-input label="%" name="tp_rate" colspan="4"  class="text-right" readonly />
                                <x-text-input label="Charge Amount" name="tp_rate_amount" colspan="8"  class="text-right" readonly />
                                <x-text-input label="CWT Amount" name="tp_cwt_amount" colspan="8"  class="text-right" readonly />
                                <x-text-input label="%" name="tp_cwt" colspan="4"  class="text-right" readonly />
                                <x-text-input label="TP Amount" name="tp_amount"  class="text-right" readonly />
                            </div>
                        </div>
                        <div class="bg-white shadow sm:rounded-lg p-6 my-2 space-y-2">
                            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Trade In</h2>
                            <div class="grid grid-cols-12 gap-4">
                                <x-text-input label="Item IMEI/Code" name="ti_code" />
                                <input type="hidden" name="ti_model_id" id="ti_model_id">
                                <x-text-input label="Item Description" name="ti_model" :options="$modelFiles" />
                                <input type="hidden" name="ti_color_id" id="ti_color_id">
                                <x-text-input label="Color" name="ti_color"  :options="$colors" colspan="6" />
                                <x-text-input label="Trade Amount" name="ti_amount"  class="text-right" colspan="6" />
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div id="snackbar" class="hidden fixed bottom-20 left-1/2 transform -translate-x-1/2 text-white text-sm px-4 py-2 rounded shadow-lg z-50 transition-opacity duration-300"></div>
    @vite('resources/js/sales-order.js')
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            showSnackbar(@json(session('success')), 'success');
        });
    </script>
</x-app-layout>
