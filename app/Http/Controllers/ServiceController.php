<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(){ $items = Service::paginate(20); return view('admin.services.index', compact('items')); }
    public function create(){ return view('admin.services.create'); }
    public function store(Request $r){
        $data = $r->validate(['slug'=>'required|unique:services,slug','name'=>'required','body'=>'nullable','is_active'=>'boolean']);
        Service::create($data); return redirect()->route('admin.services.index')->with('ok','Created');
    }
    public function show(Service $service){ return view('admin.services.show', compact('service')); }
    public function edit(Service $service){ return view('admin.services.edit', compact('service')); }
    public function update(Request $r, Service $service){
        $data = $r->validate(['slug'=>'required|unique:services,slug,'.$service->id,'name'=>'required','body'=>'nullable','is_active'=>'boolean']);
        $service->update($data); return redirect()->route('admin.services.index')->with('ok','Updated');
    }
    public function destroy(Service $service){ $service->delete(); return back()->with('ok','Deleted'); }
}
