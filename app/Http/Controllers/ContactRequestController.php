<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactRequestController extends Controller
{
    public function __construct(private ContactService $svc) {}

    public function index(){ $items = ContactRequest::latest()->paginate(20); return view('admin.contacts.index', compact('items')); }
    public function show(ContactRequest $contact){ return view('admin.contacts.show', ['item'=>$contact]); }
    public function store(Request $r){
        $data = $r->validate(['name'=>'required','email'=>'nullable|email','phone'=>'required','message'=>'nullable','source'=>'nullable']);
        $item = ContactRequest::create($data);
        $this->svc->notifyContact($item);
        return back()->with('ok','Sent');
    }
    public function destroy(ContactRequest $contact){ $contact->delete(); return back()->with('ok','Deleted'); }
}
