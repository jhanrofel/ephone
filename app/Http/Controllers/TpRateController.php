<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTpRateRequest;
use App\Http\Requests\UpdateTpRateRequest;
use App\Models\TpRate;
use Illuminate\Http\Request;

class TpRateController extends Controller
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
    public function store(StoreTpRateRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(TpRate $tpRate)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TpRate $tpRate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTpRateRequest $request, TpRate $tpRate)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TpRate $tpRate)
    {
        //
    }

    public function search(Request $request) {
        $tpId = $request->query('tpId');
        $tpTermId = $request->query('tpTermId');
        $tpRate = TpRate::where('third_party_id', $tpId)
            ->where('cc_term_id', $tpTermId)
            ->first();

        if ($tpRate) {
            return response()->json([
                'exists' => true,
                'data' => $tpRate,
            ]);
        } else {
            return response()->json([
                'exists' => false
            ]);
        }
    }
}
