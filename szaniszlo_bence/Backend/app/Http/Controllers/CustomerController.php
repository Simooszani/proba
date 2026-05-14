<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customer = Customer::all();
        return response()->json($customer, 200, options:JSON_UNESCAPED_UNICODE);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request -> validate([
            'name' => 'required|string',
            'phone_number' => 'required|numeric'
        ],[
            'required' => ':attribute mező kitöltése kötelező',
            'string' => ':attribute mezőnek szövegesnek kell lennie',
            'numeric' => ':attribute mezőnek egy telefonszámnak kell lennie'
        ],[
            'name' => 'Ügyfél neve',
            'phone_number' => 'Telefonszám'
        ]);
        try {
            Customer::create($validated);
            return response()->json(["message" => "Ügyfél hozzáadva"], 201, options:JSON_UNESCAPED_UNICODE);
        } catch (\Exception $e){
            return response()->json(["message" => "Sikertelen rögzítés"], 400);
        }
    }   

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        //
    }
}
