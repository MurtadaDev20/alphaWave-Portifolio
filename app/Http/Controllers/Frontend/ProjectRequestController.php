<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequestRequest;
use App\Models\ProjectRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectRequestController extends Controller
{
    public function __invoke(): View
    {
        return view('request-project');
    }

    public function store(StoreProjectRequestRequest $request): RedirectResponse
    {
        $reference = $this->generateReference();

        $projectRequest = ProjectRequest::query()->create($request->validated() + [
            'reference_number' => $reference,
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            'has_design' => $request->boolean('has_design'),
            'has_domain' => $request->boolean('has_domain'),
            'has_hosting' => $request->boolean('has_hosting'),
        ]);

        $whatsappLink = $projectRequest->whatsappLink();

        return back()->with([
            'success' => $whatsappLink
                ? 'سجلنا طلبك برقم '.$reference.'. اضغط إرسال داخل واتساب حتى يوصلنا.'
                : 'تم استلام طلب مشروعك بنجاح. رقم الطلب: '.$reference,
            'whatsapp_link' => $whatsappLink,
        ]);
    }

    private function generateReference(): string
    {
        do {
            $reference = 'AW-'.now()->format('Ymd').'-'.random_int(1000, 9999);
        } while (ProjectRequest::query()->where('reference_number', $reference)->exists());

        return $reference;
    }
}
