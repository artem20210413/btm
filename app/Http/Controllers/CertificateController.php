<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index(){ $items = Certificate::latest()->paginate(20); return view('admin.certificates.index', compact('items')); }
    public function create(){ return view('admin.certificates.create'); }
    public function store(Request $r){
        $data = $r->validate(['title'=>'required','standard'=>'nullable','what_confirms'=>'nullable','valid_until'=>'nullable|date','file_path'=>'nullable']);
        Certificate::create($data); return redirect()->route('admin.certificates.index')->with('ok','Created');
    }
    public function show(Certificate $certificate){ return view('admin.certificates.show', compact('certificate')); }
    public function edit(Certificate $certificate){ return view('admin.certificates.edit', compact('certificate')); }
    public function update(Request $r, Certificate $certificate){
        $data = $r->validate(['title'=>'required','standard'=>'nullable','what_confirms'=>'nullable','valid_until'=>'nullable|date','file_path'=>'nullable']);
        $certificate->update($data); return redirect()->route('admin.certificates.index')->with('ok','Updated');
    }
    public function destroy(Certificate $certificate){ $certificate->delete(); return back()->with('ok','Deleted'); }
}
