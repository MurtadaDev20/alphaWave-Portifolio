<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHostingRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'website' => ['prohibited'],
            'privacy_accepted' => ['accepted'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9٠-٩+()\-\s]{7,30}$/u'],
            'service_type' => ['required', 'in:managed_hosting,vps,monitoring'],
            'server_type' => ['nullable', 'string', 'max:100'],
            'domain' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'يرجى إدخال رقم هاتف صحيح.',
            'full_name.required' => 'الاسم الكامل مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'website.prohibited' => 'تعذر إرسال النموذج. يرجى المحاولة مرة أخرى.',
            'privacy_accepted.accepted' => 'يجب الموافقة على سياسة الخصوصية.',
            'service_type.required' => 'نوع خدمة الاستضافة مطلوب.',
        ];
    }
}
