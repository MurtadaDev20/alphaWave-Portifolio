<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __invoke(): View
    {
        return view('contact');
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::query()->create($request->validated() + [
            'ip_address' => $request->ip(),
            'is_read' => false,
            'is_archived' => false,
        ]);

        return back()->with('success', 'تم استلام رسالتك بنجاح، وسيتواصل معك فريقنا قريباً.');
    }
}
