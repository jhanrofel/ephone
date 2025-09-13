<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSalesOrderRequest;
use App\Models\Ar;
use App\Models\Branch;
use App\Models\Company;
use App\Models\CcBank;
use App\Models\CcTerminal;
use App\Models\CcTerm;
use App\Models\Color;
use App\Models\Customer;
use App\Models\Item;
use App\Models\ModeOfPayment;
use App\Models\ModelFile;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\ThirdParty;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class SalesOrderController extends Controller
{
    public function index()
    {
        $controlNo = SalesOrder::where('company_id', Auth::user()->company_id)
            ->where('branch_id', Auth::user()->branch_id)
            ->orderBy('control_no', 'desc')
            ->value('control_no') + 1 ?? 1;
        $branches = Branch::all()->pluck('name','id');
        $companies = Company::all()->pluck('name','id');
        $mops = ModeOfPayment::all()->pluck('name','id')->prepend('', '');
        $ccBanks = CcBank::all()->pluck('name','id')->prepend('', '');
        $ccTerminals = CcTerminal::all()->pluck('name','id')->prepend('', '');
        $ccTerms = CcTerm::all()->pluck('name','id')->prepend('', '');
        $thirdParties = ThirdParty::all()->pluck('name','id')->prepend('', '');
        $colors = Color::orderBy('name')->pluck('name','id');
        $modelFiles = ModelFile::orderBy('description')->pluck('description','id');
        $customers = Customer::orderBy('name')->get(['id','name','address']);
        return view('sales-order.index', compact(
            'branches',
            'companies',
            'mops',
            'controlNo',
            'ccBanks',
            'ccTerminals',
            'ccTerms',
            'thirdParties',
            'colors',
            'modelFiles',
            'customers',
        ));
    }

    public function store(StoreSalesOrderRequest $request)
    {
        $validated = $request->validated();

        $totalAmount = 0;
        $items = json_decode($request->input('items_json', '[]'), true);
        foreach ($items as $item) {
            $totalAmount += floatval($item['subtotal']);
        }

        if ($validated['mop'] == 5 ) {
            if ($request->input('ti_color_id')) {
                $color = $request->input('ti_color_id');
            } else {
                $newColor = Color::create([
                    'name' => $validated['ti_color'],
                ]);
                $color = $newColor->id;
            }

            if ($request->input('ti_model_id')) {
                $model = $request->input('ti_model_id');
            } else {
                $newModel = ModelFile::create([
                    'description' => $validated['ti_model'],
                ]);
                $model = $newModel->id;
            }
            
            $tradeInItem = Item::create([
                'model_file_id' => $model,
                'color_id' => $color,
                'code' => $validated['ti_code'],
                'cost' => $validated['ti_amount'],
            ]);
        }

        $salesOrder = SalesOrder::create([
            'company_id' => $request->input('company'),
            'branch_id' => $request->input('branch'),
            'control_no' => $request->input('control_no'),
            'invoice_no' => $validated['invoice_no'],
            'invoice_date' => $request->input('invoice_date'),
            'customer_id' => $request->input('customer_id'),
            'mode_of_payment_id' => $validated['mop'],
            'total_amount' => $totalAmount,
            'remarks' => $request->input('remarks'),
            'cc_terminal_id' => $validated['cc_terminal'] ?? null,
            'cc_bank_id' => $validated['cc_bank'] ?? null,
            'cc_term_id' => $validated['cc_term'] ?? null,
            'bank_rate' => $request->input('bank_rate') ?? 0,
            'bank_rate_amount' => $request->input('bank_rate_amount') ?? 0,
            'cwt_rate' => $request->input('cwt_rate') ?? 0,
            'cwt_amount' => $request->input('cwt_amount') ?? 0,
            'charge_slip_no' => $validated['charge_slip_no'],
            'cash_receive' => $request->input('cash_receive') ?? 0,
            'third_party_id' => $validated['tp'] ?? null,
            'tp_term_id' => $validated['tp_term'] ?? null,
            'tp_rate' => $request->input('tp_rate') ?? 0,
            'tp_rate_amount' => $request->input('tp_rate_amount') ?? 0,
            'tp_cwt' => $request->input('tp_cwt') ?? 0,
            'tp_cwt_amount' => $request->input('tp_cwt_amount') ?? 0,
            'ti_item_id' => $tradeInItem->id ?? null,
        ]);
        
        foreach ($items as $item) {
            SalesOrderItem::create([
                'sales_order_id' => $salesOrder->id,
                'item_id' => $item['itemId'],
                'qty' => $item['qty'],
                'cost' => $item['cost'],
                'price' => $item['price'],
                'price_orig' => $item['priceOrig'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        Ar::create([
            'sales_order_id' => $salesOrder->id,
        ]);

        return redirect()->back()->with('success', 'Sales order saved successfully.');
    }

    public function update(StoreSalesOrderRequest $request)
    {
        $validated = $request->validated();

        $totalAmount = 0;
        $items = json_decode($request->input('items_json', '[]'), true);
        foreach ($items as $item) {
            $totalAmount += floatval($item['subtotal']);
        }

        $salesOrder = SalesOrder::where('company_id', $request->input('company'))
            ->where('branch_id', $request->input('branch'))
            ->where('control_no', $request->input('control_no'))
            ->first();

        // if ($validated['mop'] == 5 ) {
        //     if ($request->input('ti_color_id')) {
        //         $color = $request->input('ti_color_id');
        //     } else {
        //         $newColor = Color::create([
        //             'name' => $validated['ti_color'],
        //         ]);
        //         $color = $newColor->id;
        //     }

        //     if ($request->input('ti_model_id')) {
        //         $model = $request->input('ti_model_id');
        //     } else {
        //         $newModel = ModelFile::create([
        //             'description' => $validated['ti_model'],
        //         ]);
        //         $model = $newModel->id;
        //     }
            
        //     $tradeInItem = Item::create([
        //         'model_file_id' => $model,
        //         'color_id' => $color,
        //         'code' => $validated['ti_code'],
        //         'cost' => $validated['ti_amount'],
        //     ]);
        // }

        $salesOrder->update([
            'invoice_no' => $validated['invoice_no'],
            'invoice_date' => $request->input('invoice_date'),
            'customer_id' => $request->input('customer_id'),
            'mode_of_payment_id' => $validated['mop'],
            'total_amount' => $totalAmount,
            'remarks' => $request->input('remarks'),
            'cc_terminal_id' => $validated['cc_terminal'] ?? null,
            'cc_bank_id' => $validated['cc_bank'] ?? null,
            'cc_term_id' => $validated['cc_term'] ?? null,
            'bank_rate' => $request->input('bank_rate') ?? 0,
            'bank_rate_amount' => $request->input('bank_rate_amount') ?? 0,
            'cwt_rate' => $request->input('cwt_rate') ?? 0,
            'cwt_amount' => $request->input('cwt_amount') ?? 0,
            'charge_slip_no' => $validated['charge_slip_no'],
            'cash_receive' => $request->input('cash_receive') ?? 0,
            'third_party_id' => $validated['tp'] ?? null,
            'tp_term_id' => $validated['tp_term'] ?? null,
            'tp_rate' => $request->input('tp_rate') ?? 0,
            'tp_rate_amount' => $request->input('tp_rate_amount') ?? 0,
            'tp_cwt' => $request->input('tp_cwt') ?? 0,
            'tp_cwt_amount' => $request->input('tp_cwt_amount') ?? 0,
            'ti_item_id' => $tradeInItem->id ?? null,
        ]);
        
        SalesOrderItem::where('sales_order_id', $salesOrder->id)->delete();
        foreach ($items as $item) {
            SalesOrderItem::create([
                'sales_order_id' => $salesOrder->id,
                'item_id' => $item['itemId'],
                'qty' => $item['qty'],
                'cost' => $item['cost'],
                'price' => $item['price'],
                'price_orig' => $item['priceOrig'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        return redirect()->back()->with('success', 'Sales order updated successfully.');
    }

    public function searchSalesOrder(Request $request) {
        $companyId = $request->query('companyId');
        $branchId = $request->query('branchId');
        $controlNo = $request->query('controlNo');

        $salesOrder = SalesOrder::where('company_id', $companyId)
            ->where('branch_id', $branchId)
            ->where('control_no', $controlNo)
            ->first();

        if ($salesOrder) {
            $customer = Customer::find($salesOrder->customer_id);
            $items = SalesOrderItem::with(['item.modelFile'])->where('sales_order_id', $salesOrder->id)->get();
            $tiItem = Item::with(['modelFile', 'color'])->find($salesOrder->ti_item_id);

            return response()->json([
                'exists' => true,
                'salesOrder' => $salesOrder,
                'customer' => $customer,
                'items' => $items,
                'tiItem' => $tiItem,
            ]);
        } else {
            return response()->json(['exists' => false]);
        }
    }
}
