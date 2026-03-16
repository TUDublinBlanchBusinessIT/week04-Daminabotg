<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function new()
    {
        return view('customers.new');
    }

    public function create(Request $request)
    {
        Customer::create([
            'firstname' => $request->firstname,
            'surname'   => $request->surname,
        ]);

        echo "Saved!<br>";
        echo "Firstname= " . $request->firstname;
        echo "<br>Surname= " . $request->surname;
    }

    // STEP 3: show edit form
    public function edit($id)
    {
        $customer = Customer::find($id);
        return view('customers.edit')->with('customer', $customer);
    }

    // STEP 3: handle update
    public function update(Request $request)
    {
        $customer = Customer::find($request->id);
        $customer->firstname = $request->firstname;
        $customer->surname = $request->surname;
        $customer->save();

        echo "Updated!<br>";
        echo "Firstname= " . $customer->firstname;
        echo "<br>Surname= " . $customer->surname;
    }
}