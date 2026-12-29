@extends('layouts.app', ['pageName' => __('messages.pages.terms')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.terms')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.terms')" />

            <div class="rich mt-10 max-w-3xl leading-8 text-brand-muted">
                    <div>{{ rich_text($page?->content) }}</div>
                    <ul>
                        <li>المعلومات المعروضة في الموقع تعريفية ولا تعد عرضاً ملزماً دون اتفاق مكتوب.</li>
                        <li>تختلف مدة وتكلفة المشاريع حسب النطاق، التكاملات، وحجم الدعم المطلوب.</li>
                        <li>تسليم الملفات، الصلاحيات، والدعم يتم وفق بنود العرض أو العقد المتفق عليه.</li>
                        <li>يمنع استخدام محتوى الموقع أو الهوية دون إذن مسبق من ALPHA WAVE TECH.</li>
                    </ul>
            </div>
        </div>
    </section>
@endsection
