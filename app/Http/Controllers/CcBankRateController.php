<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCcBankRateRequest;
use App\Http\Requests\UpdateCcBankRateRequest;
use App\Models\CcBankRate;
use Illuminate\Http\Request;

class CcBankRateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCcBankRateRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(CcBankRate $ccBankRate)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CcBankRate $ccBankRate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCcBankRateRequest $request, CcBankRate $ccBankRate)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CcBankRate $ccBankRate)
    {
        //
    }

    public function search(Request $request) {
        $ccBankId = $request->query('ccBankId');
        $cctTermId = $request->query('ccTermId');
        $ccBankRate = CcBankRate::where('cc_bank_id', $ccBankId)
            ->where('cc_term_id', $cctTermId)
            ->first();

        if ($ccBankRate) {
            return response()->json([
                'exists' => true,
                'data' => $ccBankRate,
            ]);
        } else {
            return response()->json([
                'exists' => false
            ]);
        }
    }
}
