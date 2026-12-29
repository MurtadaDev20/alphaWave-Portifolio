@extends('layouts.app', ['pageName' => __('messages.pages.request_project')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.request_project')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.request_project')" :description="'اكتب احتياجك ونرجع لك بخطة أولية ونطاق عمل.'" />

            <x-form-shell :action="route('request-project.store')" class="mt-10 max-w-4xl">
                <x-field name="full_name" label="الاسم الكامل" required maxlength="255" autocomplete="name" />
                <x-field name="phone" label="رقم الهاتف" type="tel" required maxlength="30" autocomplete="tel" />
                <x-field name="email" label="البريد الإلكتروني" type="email" required maxlength="255" autocomplete="email" />
                <x-field name="company_name" label="اسم الشركة أو المحل" maxlength="255" autocomplete="organization" />
                <x-field name="project_type" label="نوع المشروع" :options="\App\Models\ProjectRequest::TYPES" />
                <x-field name="project_status_type" label="مرحلة المشروع" :options="\App\Models\ProjectRequest::STAGES" />
                <x-field name="idea_description" label="احكي لنا عن المشروع" required rows="5" minlength="20" maxlength="10000" hint="شنو يشتغل محلك أو شركتك، وشنو تريد النظام يسوي." class="md:col-span-2" />

                <details class="md:col-span-2" @if ($errors->hasAny(['whatsapp', 'required_features', 'user_types', 'expected_users', 'budget', 'timeline'])) open @endif>
                    <summary class="cursor-pointer font-semibold text-brand-glow">أضف تفاصيل أكثر (اختياري)</summary>
                    <div class="mt-5 grid gap-5 md:grid-cols-2">
                        <x-field name="required_features" label="المزايا المطلوبة" rows="4" maxlength="5000" class="md:col-span-2" />
                        <x-field name="budget" label="الميزانية التقريبية" maxlength="100" />
                        <x-field name="timeline" label="المدة المتوقعة" maxlength="100" />
                        <x-field name="user_types" label="من يستخدم النظام" maxlength="255" />
                        <x-field name="expected_users" label="عدد المستخدمين المتوقع" maxlength="100" />
                        <x-field name="whatsapp" label="رقم واتساب ثاني" type="tel" maxlength="50" />
                        <div class="flex flex-wrap items-center gap-6 md:col-span-2">
                            @foreach (['has_design' => 'عندي تصميم', 'has_domain' => 'عندي دومين', 'has_hosting' => 'عندي استضافة'] as $name => $label)
                                <label class="flex items-center gap-2 text-brand-muted"><input name="{{ $name }}" value="1" type="checkbox" @checked(old($name)) class="rounded border-brand-primary/40 bg-brand-dark text-brand-primary focus:ring-brand-primary">{{ $label }}</label>
                            @endforeach
                        </div>
                    </div>
                </details>
                <x-slot:submit>إرسال الطلب عبر واتساب</x-slot:submit>
            </x-form-shell>
        </div>
    </section>
@endsection
