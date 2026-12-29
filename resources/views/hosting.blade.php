@extends('layouts.app', ['pageName' => __('messages.pages.hosting')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.hosting')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.hosting')" :description="'نجهز السيرفر ونراقبه ونأخذ نسخ احتياطية، وأنت تركز على شغلك.'" />

            <ul class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                @foreach (['استضافة Laravel مُدارة' => 'server-stack', 'تهيئة VPS' => 'cpu-chip', 'مراقبة الخوادم' => 'chart-bar', 'نسخ احتياطي' => 'circle-stack', 'حماية Cloudflare' => 'shield-check'] as $service => $icon)
                    <li class="flex items-center gap-3 rounded-xl bg-brand-card px-4 py-4 font-medium text-brand-white"><x-tech-icon :name="$icon" class="h-6 w-6" />{{ $service }}</li>
                @endforeach
            </ul>
            <x-form-shell :action="route('hosting.store')" class="mt-10 max-w-4xl">
                <x-field name="full_name" label="الاسم الكامل" required maxlength="255" autocomplete="name" />
                <x-field name="phone" label="رقم الهاتف" type="tel" required maxlength="30" autocomplete="tel" />
                <x-field name="email" label="البريد الإلكتروني" type="email" required maxlength="255" autocomplete="email" />
                <x-field name="service_type" label="نوع الخدمة" required :options="['managed_hosting' => 'استضافة مُدارة', 'vps' => 'تهيئة VPS', 'monitoring' => 'مراقبة ودعم']" />
                <x-field name="domain" label="الدومين" maxlength="255" />
                <x-field name="server_type" label="نوع السيرفر الحالي" maxlength="100" />
                <x-field name="message" label="تفاصيل إضافية" rows="4" maxlength="5000" class="md:col-span-2" />
                <x-slot:submit>إرسال طلب الاستضافة</x-slot:submit>
            </x-form-shell>
        </div>
    </section>
@endsection
