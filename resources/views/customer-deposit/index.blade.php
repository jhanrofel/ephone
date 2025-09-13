<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Customer Deposit</h2>
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form id="customer-deposit-form" method="POST" action="{{ route('customer-deposit.store') }}">
                @csrf
                <input type="hidden" name="_method" value="POST" id="method-field">
                <div class="bg-white shadow sm:rounded-lg p-6 space-y-2 my-2">
                    <div class="grid grid-cols-12 gap-4">
                        <x-select-input label="Branch" name="branch" :options="$branches" :selected="old('branch_id')" colspan="3" required />
                        <x-select-input label="Company" name="company" :options="$companies" :selected="old('company_id')" colspan="3" required />
                    </div>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-6 space-y-2">
                    <div class="grid grid-cols-12 gap-4">
                        <x-text-input label="Control Number" name="control_no" value=""  colspan="2" required />
                        <div class="flex flex-col justify-end col-span-2">
                            <div class="flex gap-2">
                                <x-primary-button id="cn_prev" disabled>{{ __('<') }}</x-primary-button>
                                <x-primary-button id="cn_next" disabled>{{ __('>') }}</x-primary-button>
                            </div>
                        </div>
                        <x-text-input label="Receipt Number" name="receipt_no" colspan="3" value="" required />
                        <x-text-input label="Date" name="transaction_date" type="date" colspan="3" value="" required />
                    </div>
                    <div class="grid grid-cols-12 gap-4">
                        <input type="hidden" name="customer_id" id="customer_id" value="{{ old('customer_id') }}">
                        <x-text-input label="Name" name="customer_name" colspan="4" datalist required />
                        <datalist id="customer_name_list">
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->name }}" data-id="{{ $customer->id }}" data-address="{{ $customer->address }}" data-contact_no="{{ $customer->contact_no }}"></option>
                            @endforeach
                        </datalist>
                        <x-text-input label="Contact No" name="customer_contact_no" colspan="4" required />
                        <x-text-input label="Address" name="customer_address" colspan="8" required />
                    </div>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-6 space-y- my-2">
                    <div class="grid grid-cols-12 gap-4">
                        <input type="hidden" name="model_file_id" id="model_file_id" value="{{ old('model_file_id') }}">
                        <x-text-input label="Item Description" name="model_file_name" :options="$modelFiles" colspan="6" />
                        <x-text-input label="Amount" name="amount" value="0.00" colspan="4" class="text-right" />
                        <x-text-input label="Address" name="address" value="" colspan="8" />
                        <x-text-input label="Remarks" name="remarks" value="" colspan="8"/>
                    </div>
                    <div class="flex justify-between mt-4">
                        <div class="flex justify-start space-x-2">
                            <x-primary-submit-button id="save_btn">{{ __('Save') }}</x-primary-submit-button>
                            <x-primary-submit-button id="update_btn" class="hidden">{{ __('Update') }}</x-primary-submit-button>
                            <x-primary-button id="clear_btn">{{ __('Clear') }}</x-primary-submit-button>
                        </div>
                        <div class="flex justify-start space-x-2">
                            <x-primary-submit-button id="delete_btn" class="hidden bg-red-500">{{ __('Delete') }}</x-primary-submit-button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div id="snackbar" class="hidden fixed bottom-20 left-1/2 transform -translate-x-1/2 text-white text-sm px-4 py-2 rounded shadow-lg z-50 transition-opacity duration-300"></div>
    @vite('resources/js/customer-deposit.js')
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            showSnackbar(@json(session('success')), 'success');
        });
    </script>
</x-app-layout>
