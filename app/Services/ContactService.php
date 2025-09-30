<?php

namespace App\Services;

use App\Models\{ContactRequest, ServiceRequest};
use Illuminate\Support\Facades\Log;

class ContactService
{
    public function notifyContact(ContactRequest $req): void
    {
        Log::info('Contact request received', $req->toArray());
        // Plug in Mail::to(...)->send(...) here.
    }

    public function notifyServiceRequest(ServiceRequest $req): void
    {
        Log::info('Service request received', $req->toArray());
        // Plug in Mail::to(...)->send(...) here.
    }
}
