<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'website' => ['prohibited'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9٠-٩+()\-\s]{7,30}$/u'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'inquiry_type' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'privacy_accepted' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'يرجى إدخال رقم هاتف صحيح.',
            'name.required' => 'الاسم مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'subject.required' => 'موضوع الرسالة مطلوب.',
            'message.required' => 'نص الرسالة مطلوب.',
            'message.min' => 'يرجى كتابة رسالة أوضح لا تقل عن 10 أحرف.',
            'privacy_accepted.accepted' => 'يجب الموافقة على سياسة الخصوصية.',
            'website.prohibited' => 'تعذر إرسال النموذج. يرجى المحاولة مرة أخرى.',
        ];
    }
}
