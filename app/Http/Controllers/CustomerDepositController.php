<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerDepositRequest;
use App\Http\Requests\UpdateCustomerDepositRequest;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Customer;
use App\Models\CustomerDeposit;
use App\Models\ModelFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CustomerDepositController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $branches = Branch::all()->pluck('name','id')->prepend('', '');
        $companies = Company::all()->pluck('name','id')->prepend('', '');
        $modelFiles = ModelFile::orderBy('description')->pluck('description','id');
        $customers = Customer::orderBy('name')->get(['id','name','address','contact_no']);
        return view('customer-deposit.index', compact(
            'branches',
            'companies',
            'customers',
            'modelFiles',
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer-deposit.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerDepositRequest $request)
    {
        $validated = $request->validated();

        $customerId = $request->input('customer_id');

        $customer = Customer::updateOrCreate(
            ['id' => $customerId],
            [
                'name' => $validated['customer_name'],
                'address' => $validated['customer_address'],
                'contact_no' => $validated['customer_contact_no'],
            ]
        );

        CustomerDeposit::create([
            'company_id' => $validated['company'],
            'branch_id' => $validated['branch'],
            'control_no' => $validated['control_no'],
            'receipt_no' => $validated['receipt_no'],
            'transaction_date' => $request->input('transaction_date'),
            'customer_id' => $customer->id,
            'model_file_id' => $request->input('model_file_id'),
            'address' => $validated['address'],
            'remarks' => $request->input('remarks'),
            'amount' => $validated['amount'],
        ]);

        return redirect()->back()->with('success', 'Customer deposit saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerDeposit $customerDeposit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerDeposit $customerDeposit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCustomerDepositRequest $request)
    {
        $validated = $request->validated();

        $customerId = $request->input('customer_id');

        $customer = Customer::updateOrCreate(
            ['id' => $customerId],
            [
                'name' => $validated['customer_name'],
                'address' => $validated['customer_address'],
                'contact_no' => $validated['customer_contact_no'],
            ]
        );

        $customerDeposit = CustomerDeposit::find($request->input('control_no'));

        $customerDeposit->update([
            'company_id' => $validated['company'],
            'branch_id' => $validated['branch'],
            'control_no' => $validated['control_no'],
            'receipt_no' => $validated['receipt_no'],
            'transaction_date' => $request->input('transaction_date'),
            'customer_id' => $customer->id,
            'model_file_id' => $request->input('model_file_id'),
            'address' => $validated['address'],
            'remarks' => $request->input('remarks'),
            'amount' => $validated['amount'],
        ]);

        return redirect()->back()->with('success', 'Customer deposit saved successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerDeposit $customerDeposit)
    {
        //
    }

    public function search(Request $request) {
        $controlNo = $request->query('controlNo');
        $branchId = $request->query('branchId');
        if ($controlNo) {
            $customerDeposit = CustomerDeposit::with(['customer','modelFile'])
                ->where('branch_id', $branchId)
                ->where('control_no', $controlNo)
                ->first();
            if ($customerDeposit) {
                return response()->json([
                    'exists' => true,
                    'data' => $customerDeposit,
                ]);
            }
        } else {
            $customerDeposit = CustomerDeposit::where('branch_id', $branchId)
                ->orderBy('control_no', 'desc')
                ->first();
            if ($customerDeposit) {
                return response()->json([
                    'exists' => true,
                    'data' => $customerDeposit,
                ]);
            }
        }
        return response()->json(['exists' => false]);
    }
}
