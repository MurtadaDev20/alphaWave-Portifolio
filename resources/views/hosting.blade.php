@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.hosting')]]" class="mb-8" />
            <x-section-heading
                :title="__('messages.pages.hosting')"
                :description="'استضافة مُدارة، مراقبة، وتهيئة إنتاجية لمواقع Laravel والمشاريع التجارية.'"
            />
            <div class="mt-12 grid gap-5 md:grid-cols-5">
                @foreach (['استضافة Laravel مُدارة', 'تهيئة VPS', 'مراقبة الخوادم', 'نسخ احتياطي', 'حماية Cloudflare'] as $service)
                    <article class="card-tech md:col-span-1">
                        <span class="text-lg font-bold text-brand-glow">0{{ $loop->iteration }}</span>
                        <h2 class="mt-3 text-lg font-semibold text-white">{{ $service }}</h2>
                    </article>
                @endforeach
            </div>
            <div class="mx-auto mt-12 max-w-3xl card-tech">
                @if (session('success'))
                    <div class="mb-5 rounded-2xl border border-brand-primary/40 bg-brand-primary/10 p-4 text-brand-glow">{{ session('success') }}</div>
                @endif
                <form action="{{ route('hosting.store') }}" method="POST" class="grid gap-5 md:grid-cols-2">
                    @csrf
                    <input name="full_name" value="{{ old('full_name') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="الاسم الكامل">
                    <input name="email" value="{{ old('email') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="البريد الإلكتروني">
                    <input name="phone" value="{{ old('phone') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="رقم الجوال">
                    <select name="service_type" class="rounded-2xl border-brand-border bg-brand-card text-white focus:border-brand-primary focus:ring-brand-primary">
                        <option value="">نوع الخدمة</option>
                        <option value="managed_hosting">استضافة مُدارة</option>
                        <option value="vps">تهيئة VPS</option>
                        <option value="monitoring">مراقبة ودعم</option>
                    </select>
                    <input name="server_type" value="{{ old('server_type') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="نوع السيرفر إن وجد">
                    <input name="domain" value="{{ old('domain') }}" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary" placeholder="الدومين">
                    <textarea name="message" rows="5" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary md:col-span-2" placeholder="تفاصيل إضافية">{{ old('message') }}</textarea>
                    @if ($errors->any())
                        <div class="rounded-2xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-200 md:col-span-2">{{ $errors->first() }}</div>
                    @endif
                    <x-button type="submit" class="md:col-span-2">إرسال طلب الاستضافة</x-button>
                </form>
            </div>
        </div>
    </section>
@endsection
