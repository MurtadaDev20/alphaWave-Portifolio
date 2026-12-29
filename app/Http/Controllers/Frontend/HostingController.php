<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHostingRequestRequest;
use App\Models\HostingRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HostingController extends Controller
{
    public function __invoke(): View
    {
        return view('hosting');
    }

    public function store(StoreHostingRequestRequest $request): RedirectResponse
    {
        HostingRequest::query()->create($request->safe()->except('privacy_accepted') + [
            'status' => 'new',
        ]);

        return back()->with('success', 'تم استلام طلب الاستضافة بنجاح، وسنراجع التفاصيل ونتواصل معك.');
    }
}
