@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.contact')]]" class="mb-8" />
            <x-section-heading
                :title="__('messages.pages.contact')"
                :description="'تواصل معنا لمناقشة مشروعك القادم أو طلب استشارة تقنية سريعة.'"
            />
            <div class="mt-12 grid gap-8 lg:grid-cols-[0.8fr_1.2fr]">
                <aside class="card-tech">
                    <h2 class="text-2xl font-semibold text-white">معلومات التواصل</h2>
                    <ul class="mt-6 space-y-4 leading-8 text-brand-muted">
                        <li>{{ setting('contact.email', 'hello@alphawave.tech') }}</li>
                        <li dir="ltr" class="text-right">{{ setting('contact.phone', '+966 50 000 0000') }}</li>
                        <li>{{ setting('contact.address', 'الرياض، المملكة العربية السعودية') }}</li>
                        <li>{{ setting('contact.working_hours', 'الأحد - الخميس، 9 صباحاً - 6 مساءً') }}</li>
                    </ul>
                </aside>
                <div class="card-tech">
                    @if (session('success'))
                        <div class="mb-5 rounded-2xl border border-brand-primary/40 bg-brand-primary/10 p-4 text-brand-glow">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('contact.store') }}" method="POST" class="grid gap-5">
                        @csrf
                        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                        <input name="name" value="{{ old('name') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="{{ __('messages.forms.name') }}">
                        <input name="email" value="{{ old('email') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="{{ __('messages.forms.email') }}">
                        <input name="phone" value="{{ old('phone') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="{{ __('messages.forms.phone') }}">
                        <input name="subject" value="{{ old('subject') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="موضوع الرسالة">
                        <select name="inquiry_type" class="rounded-2xl border-brand-border bg-brand-card text-white focus:border-brand-primary focus:ring-brand-primary">
                            <option value="">نوع الاستفسار</option>
                            <option value="project">مشروع جديد</option>
                            <option value="support">دعم فني</option>
                            <option value="hosting">استضافة</option>
                        </select>
                        <textarea name="message" rows="5" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="{{ __('messages.forms.placeholder_message') }}">{{ old('message') }}</textarea>
                        <label class="flex items-center gap-3 text-sm text-brand-muted">
                            <input name="privacy_accepted" value="1" type="checkbox" class="rounded border-brand-border bg-white/5 text-brand-primary focus:ring-brand-primary">
                            أوافق على سياسة الخصوصية
                        </label>
                        @if ($errors->any())
                            <div class="rounded-2xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-200">{{ $errors->first() }}</div>
                        @endif
                        <x-button type="submit" class="w-full">{{ __('messages.buttons.send') }}</x-button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
