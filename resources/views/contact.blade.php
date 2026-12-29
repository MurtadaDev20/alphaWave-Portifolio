@extends('layouts.app', ['pageName' => __('messages.pages.contact')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.contact')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.contact')" :description="'اكتب لنا عن مشروعك أو سؤالك، والواتساب أسرع طريق.'" />

            <div class="mt-10 grid gap-8 lg:grid-cols-[0.7fr_1.3fr]">
                <div>
                    @if (whatsapp_url())
                        <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="btn-primary w-full">راسلنا واتساب</a>
                    @endif
                    <dl class="mt-8 space-y-6">
                        @foreach (['phone' => 'الهاتف', 'email' => 'البريد الإلكتروني', 'address' => 'العنوان', 'working_hours' => 'أوقات الدوام'] as $key => $label)
                            @if (filled($value = setting('contact.'.$key)))
                                <div>
                                    <dt class="text-sm text-brand-muted">{{ $label }}</dt>
                                    <dd class="mt-1 text-lg text-brand-white">
                                        @if ($key === 'phone')
                                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $value) }}" class="hover:text-brand-glow"><bdi dir="ltr">{{ $value }}</bdi></a>
                                        @elseif ($key === 'email')
                                            <a href="mailto:{{ $value }}" class="hover:text-brand-glow">{{ $value }}</a>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                </div>

                <x-form-shell :action="route('contact.store')">
                    <x-field name="name" label="الاسم الكامل" required maxlength="255" autocomplete="name" />
                    <x-field name="email" label="البريد الإلكتروني" type="email" required maxlength="255" autocomplete="email" />
                    <x-field name="phone" label="رقم الهاتف" type="tel" maxlength="30" autocomplete="tel" />
                    <x-field name="inquiry_type" label="نوع الاستفسار" :options="['project' => 'مشروع جديد', 'support' => 'دعم فني', 'hosting' => 'استضافة']" />
                    <x-field name="subject" label="موضوع الرسالة" required maxlength="255" class="md:col-span-2" />
                    <x-field name="message" label="الرسالة" required rows="5" maxlength="5000" class="md:col-span-2" />
                    <x-slot:submit>إرسال الرسالة</x-slot:submit>
                </x-form-shell>
            </div>
        </div>
    </section>
@endsection
