<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'website' => ['prohibited'],
            'full_name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9٠-٩+()\-\s]{7,30}$/u'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'project_type' => ['nullable', 'string', 'max:100'],
            'project_status_type' => ['nullable', 'string', 'max:100'],
            'idea_description' => ['required', 'string', 'min:20', 'max:10000'],
            'required_features' => ['nullable', 'string', 'max:5000'],
            'user_types' => ['nullable', 'string', 'max:255'],
            'expected_users' => ['nullable', 'string', 'max:100'],
            'has_design' => ['nullable', 'boolean'],
            'has_domain' => ['nullable', 'boolean'],
            'has_hosting' => ['nullable', 'boolean'],
            'server_type' => ['nullable', 'string', 'max:100'],
            'budget' => ['nullable', 'string', 'max:100'],
            'timeline' => ['nullable', 'string', 'max:100'],
            'preferred_contact' => ['nullable', 'string', 'max:100'],
            'privacy_accepted' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'يرجى إدخال رقم هاتف صحيح.',
            'full_name.required' => 'الاسم الكامل مطلوب.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'idea_description.required' => 'وصف الفكرة أو المشروع مطلوب.',
            'idea_description.min' => 'يرجى كتابة وصف أوضح لا يقل عن 20 حرفاً.',
            'privacy_accepted.accepted' => 'يجب الموافقة على سياسة الخصوصية.',
            'website.prohibited' => 'تعذر إرسال النموذج. يرجى المحاولة مرة أخرى.',
        ];
    }
}
