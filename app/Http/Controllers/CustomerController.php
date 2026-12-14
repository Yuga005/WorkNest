<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Redirect;

class CustomerController extends Controller
{
    //display the customer list
    public function index(){
        $customers = Customer::all();
$totalCustomers = $customers->count();
        return view('customers.index',compact('customers','totalCustomers'));
    }
    public function create(){
        return view('customers.create');
    }

    public function store(Request $request){
        $validated=$request->validate([
            'name'=> 'required|string:max:255',
            'email'=>'required|email:rfc,dns|unique:customers,email',
            'mobile'=>'nullable|regex:/^[6-9][0-9]{9}$/',
            'status'=>'required|in:Active,Pending,Inactive'
        ]);
        Customer::create($validated);
        return redirect()->route('customers.index')->with('success','Customer Added Successfully!');
    }
    public function edit($id){
        $customer=Customer::findOrFail($id);
        return view('customers.edit',compact('customer'));

    }
    public function update(Request $request, $id)
{
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email:rfc,dns|unique:customers,email,' . $id,
    'mobile' => 'nullable|regex:/^[6-9][0-9]{9}$/',
    'status' => 'required|in:Active,Pending,Inactive',
]);
$customer = Customer::findOrFail($id);
$customer->update($validated);
return redirect()->route('customers.index')
    ->with('success', 'Customer updated successfully!');
}

public function destroy($id){
    $customer=Customer::findOrFail($id);
    $customer->delete();
return redirect()->route('customers.index')->with('success','Customer Deleted Successfully');    
}

}
