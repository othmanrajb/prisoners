<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prison;

class PrisonController extends Controller
{
    public function index()
    {
        $prisons = Prison::all();
        return view('prisons.index', compact('prisons'));
    }
    public function create()
    {
        return view('prisons.create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'prison_name' => 'required',
            'prison_city' => 'required',
            'prison_code' => 'required',
            'prison_manager' => 'required',
            'prisoners_number' => 'required',
        ]);
        $prison = Prison::create($data);
        return redirect('/prisons');
    }
    public function edit($id)
    {
        $prison = Prison::find($id);
        return view('prisons.edit', compact('prison'));
    }
    public function update(Request $request, $id)
    {
        $prison = Prison::find($id);
        $prison->update($request->all());
        return redirect('/prisons');
    }
    public function destroy($id)
    {
        $prison = Prison::find($id);
        $prison->delete();
        return redirect('/prisons');
    }
}
