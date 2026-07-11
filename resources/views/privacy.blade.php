@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-4xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.privacy')]]" class="mb-8" />
            <div class="card-tech">
                <h1 class="text-3xl font-bold text-white">{{ __('messages.pages.privacy') }}</h1>
                <div class="prose prose-invert mt-6 max-w-none prose-p:leading-8 prose-li:leading-8">
                    <p>{{ $page?->content ?? 'نحترم خصوصيتك ونستخدم بيانات النماذج فقط للتواصل حول طلبك أو تقديم الخدمة المطلوبة.' }}</p>
                    <ul>
                        <li>نجمع البيانات التي ترسلها طوعاً عبر نماذج التواصل وطلب المشروع.</li>
                        <li>تستخدم البيانات للرد على الاستفسارات، إعداد العروض، وتحسين الخدمة.</li>
                        <li>لا نشارك بياناتك مع أطراف خارجية إلا عند الحاجة الفنية لتنفيذ الخدمة وبالقدر اللازم.</li>
                        <li>يمكنك طلب تحديث أو حذف بيانات التواصل عبر البريد الرسمي.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
