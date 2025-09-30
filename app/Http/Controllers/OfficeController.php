<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    public function index(){ $items = Office::paginate(20); return view('admin.offices.index', compact('items')); }
    public function create(){ return view('admin.offices.create'); }
    public function store(Request $r){
        $data = $r->validate(['title'=>'required','address'=>'required','city'=>'nullable','country'=>'nullable','email'=>'nullable|email','phone1'=>'nullable','phone2'=>'nullable','hours'=>'nullable','lat'=>'nullable|numeric','lng'=>'nullable|numeric','is_main'=>'boolean']);
        Office::create($data); return redirect()->route('admin.offices.index')->with('ok','Created');
    }
    public function show(Office $office){ return view('admin.offices.show', compact('office')); }
    public function edit(Office $office){ return view('admin.offices.edit', compact('office')); }
    public function update(Request $r, Office $office){
        $data = $r->validate(['title'=>'required','address'=>'required','city'=>'nullable','country'=>'nullable','email'=>'nullable|email','phone1'=>'nullable','phone2'=>'nullable','hours'=>'nullable','lat'=>'nullable|numeric','lng'=>'nullable|numeric','is_main'=>'boolean']);
        $office->update($data); return redirect()->route('admin.offices.index')->with('ok','Updated');
    }
    public function destroy(Office $office){ $office->delete(); return back()->with('ok','Deleted'); }
}
