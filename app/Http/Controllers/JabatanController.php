<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jabatan;

class JabatanController extends Controller
{
    public function index()
    {
        return Jabatan::all();
    }

    public function store(Request $request)
    {
        $data = Jabatan::create($request->all());
        return response()->json($data);
    }

    public function show($id)
    {
        return Jabatan::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $data = Jabatan::findOrFail($id);
        $data->update($request->all());
        return response()->json($data);
    }

    public function destroy($id)
    {
        $data = Jabatan::findOrFail($id);
        $data->delete();
        return response()->json(['message' => 'deleted']);
    }
}