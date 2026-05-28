<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use Illuminate\Support\Facades\Validator;

class SupplierController extends Controller
{
    public function addSupplier(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:suppliers,name',
            'contact' => 'required',
            'email' => 'required|email',
            'address' => 'required',
        ], [
            'name.required' => 'Supplier name is required.',
            'name.unique' => 'This supplier is already registered.',
            'contact.required' => 'Contact number is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'address.required' => 'Address is required.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Failed to add supplier. Please correct the errors.');
        }

        $supplier = new Supplier;
        $supplier->name = $request->name;
        $supplier->contact = $request->contact;
        $supplier->email = $request->email;
        $supplier->address = $request->address;
        $supplier->save();

        return redirect()->back()->with('success', 'Supplier added successfully.');
    }
}