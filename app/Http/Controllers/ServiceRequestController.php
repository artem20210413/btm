<?php

namespace App\Http\Controllers;

use App\Models\{ServiceRequest, Service};
use App\Services\ContactService;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function __construct(private ContactService $svc) {}

    public function index(){ $items = ServiceRequest::latest()->paginate(20); return view('admin.service_requests.index', compact('items')); }
    public function show(ServiceRequest $service_request){ return view('admin.service_requests.show', ['item'=>$service_request->load('service')]); }
    public function store(Request $r){
        $data = $r->validate(['service_id'=>'required|exists:services,id','name'=>'required','phone'=>'required','description'=>'nullable']);
        $item = ServiceRequest::create($data);
        $this->svc->notifyServiceRequest($item);
        return back()->with('ok','Sent');
    }
    public function destroy(ServiceRequest $service_request){ $service_request->delete(); return back()->with('ok','Deleted'); }
}
