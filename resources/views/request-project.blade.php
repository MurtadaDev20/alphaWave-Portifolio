@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.request_project')]]" class="mb-8" />
            <x-section-heading
                :title="__('messages.pages.request_project')"
                :description="'أخبرنا عن احتياجك وسنحول الفكرة إلى خطة تنفيذ واضحة.'"
            />
            <div class="mx-auto mt-12 max-w-3xl card-tech">
                @if (session('success'))
                    <div class="mb-5 rounded-2xl border border-brand-primary/40 bg-brand-primary/10 p-4 text-brand-glow">{{ session('success') }}</div>
                @endif
                <form action="{{ route('request-project.store') }}" method="POST" class="grid gap-5 md:grid-cols-2">
                    @csrf
                    <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                    <input name="full_name" value="{{ old('full_name') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="{{ __('messages.forms.name') }}">
                    <input name="phone" value="{{ old('phone') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="{{ __('messages.forms.phone') }}">
                    <input name="company_name" value="{{ old('company_name') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="{{ __('messages.forms.company') }}">
                    <input name="email" value="{{ old('email') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="{{ __('messages.forms.email') }}">
                    <input name="whatsapp" value="{{ old('whatsapp') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="واتساب">
                    <select name="project_type" class="rounded-2xl border-brand-border bg-brand-card text-white focus:border-brand-primary focus:ring-brand-primary">
                        <option value="">نوع المشروع</option>
                        <option value="system">نظام مخصص</option>
                        <option value="website">موقع شركة</option>
                        <option value="ecommerce">متجر إلكتروني</option>
                        <option value="hosting">استضافة وتشغيل</option>
                    </select>
                    <select name="project_status_type" class="rounded-2xl border-brand-border bg-brand-card text-white focus:border-brand-primary focus:ring-brand-primary">
                        <option value="">مرحلة المشروع</option>
                        <option value="idea">فكرة أولية</option>
                        <option value="existing">نظام قائم يحتاج تطوير</option>
                        <option value="urgent">احتياج عاجل</option>
                    </select>
                    <input name="expected_users" value="{{ old('expected_users') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="عدد المستخدمين المتوقع">
                    <textarea name="idea_description" rows="5" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary md:col-span-2" placeholder="{{ __('messages.forms.project_summary') }}">{{ old('idea_description') }}</textarea>
                    <textarea name="required_features" rows="4" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary md:col-span-2" placeholder="المزايا المطلوبة">{{ old('required_features') }}</textarea>
                    <input name="user_types" value="{{ old('user_types') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="أنواع المستخدمين">
                    <input name="budget" value="{{ old('budget') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="الميزانية التقريبية">
                    <input name="timeline" value="{{ old('timeline') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="المدة المتوقعة">
                    <input name="preferred_contact" value="{{ old('preferred_contact') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="طريقة التواصل المفضلة">
                    <div class="grid gap-3 text-sm text-brand-muted md:col-span-2 md:grid-cols-3">
                        <label><input name="has_design" value="1" type="checkbox" class="ml-2 rounded border-brand-border bg-white/5 text-brand-primary"> يوجد تصميم</label>
                        <label><input name="has_domain" value="1" type="checkbox" class="ml-2 rounded border-brand-border bg-white/5 text-brand-primary"> يوجد دومين</label>
                        <label><input name="has_hosting" value="1" type="checkbox" class="ml-2 rounded border-brand-border bg-white/5 text-brand-primary"> توجد استضافة</label>
                    </div>
                    <label class="flex items-center gap-3 text-sm text-brand-muted md:col-span-2">
                        <input name="privacy_accepted" value="1" type="checkbox" class="rounded border-brand-border bg-white/5 text-brand-primary focus:ring-brand-primary">
                        أوافق على سياسة الخصوصية
                    </label>
                    @if ($errors->any())
                        <div class="rounded-2xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-200 md:col-span-2">{{ $errors->first() }}</div>
                    @endif
                    <x-button type="submit" class="md:col-span-2">{{ __('messages.buttons.submit') }}</x-button>
                </form>
            </div>
        </div>
    </section>
@endsection
