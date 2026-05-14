<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $job = Job::all();
        return response()->json($job, 200, options:JSON_UNESCAPED_UNICODE);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request -> validate([
            'type' => 'required|string',
            'quantity' => 'required|integer',
            'output_quantity' => 'required|integer',
            'customer_id' => 'required|integer',
            'state' => 'required|boolean'
        ],[
            'required' => ':attribute mező kitöltése kötelező',
            'string' => ':attribute mezőnek szövegesnek kell lennie',
            'integer' => ':attribute mezőnek egy számnak kell lennie',
            'boolean' => ':attribute mező csak 0 és 1 lehet'
        ],[
            'type' => 'Cefre típusa',
            'quantity' => 'Cefre mennyisége',
            'output_quantity' => 'Kihozatal',
            'state' => 'Státusz'
        ]);

        Job::create($validated);
        return response()->json(["message" => "Sikeresen hozzáadva"], 201, options:JSON_UNESCAPED_UNICODE);
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $job)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Job $job, string $id)
    {
        $validated = $request -> validate([
            'output_quantity' => 'required|integer',
        ],[
            'required' => ':attribute mező kitöltése kötelező',
            'integer' => ':attribute mezőnek egy számnak kell lennie',
        ],[
            'output_quantity' => 'Kihozatal',
        ]);
        $jobkeres = Job::find($id);
        $jobkeres -> update($validated);
        return response()->json(["message" => "Sikeres frissítés"], 200, options:JSON_UNESCAPED_UNICODE);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $job)
    {
        //
    }
}
