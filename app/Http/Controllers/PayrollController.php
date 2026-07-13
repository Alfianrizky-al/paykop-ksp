<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payroll;

class PayrollController extends Controller
{
    public function index()
    {
        return Payroll::with('pegawai')->get();
    }

    public function store(Request $request)
    {
        return Payroll::create($request->all());
    }

    public function show($id)
    {
        return Payroll::with('pegawai')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $data = Payroll::findOrFail($id);
        $data->update($request->all());
        return $data;
    }

    public function destroy($id)
    {
        Payroll::destroy($id);
        return response()->json(['message' => 'deleted']);
    }
}