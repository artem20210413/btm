<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index(){ $items = Partner::orderBy('position')->paginate(50); return view('admin.partners.index', compact('items')); }
    public function create(){ return view('admin.partners.create'); }
    public function store(Request $r){
        $data = $r->validate(['name'=>'required','logo_path'=>'nullable','url'=>'nullable|url','is_active'=>'boolean','position'=>'nullable|integer']);
        Partner::create($data); return redirect()->route('admin.partners.index')->with('ok','Created');
    }
    public function show(Partner $partner){ return view('admin.partners.show', compact('partner')); }
    public function edit(Partner $partner){ return view('admin.partners.edit', compact('partner')); }
    public function update(Request $r, Partner $partner){
        $data = $r->validate(['name'=>'required','logo_path'=>'nullable','url'=>'nullable|url','is_active'=>'boolean','position'=>'nullable|integer']);
        $partner->update($data); return redirect()->route('admin.partners.index')->with('ok','Updated');
    }
    public function destroy(Partner $partner){ $partner->delete(); return back()->with('ok','Deleted'); }
}
