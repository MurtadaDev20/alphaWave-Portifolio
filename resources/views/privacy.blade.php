@extends('layouts.app', ['pageName' => __('messages.pages.privacy')])

@section('content')
    <section class="page-top">
        <div class="mx-auto max-w-7xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.privacy')]]" class="mb-8" />
            <x-section-heading level="h1" :title="__('messages.pages.privacy')" />

            <div class="rich mt-10 max-w-3xl leading-8 text-brand-muted">
                    <div>{{ rich_text($page?->content) }}</div>
                    <ul>
                        <li>نجمع البيانات التي ترسلها طوعاً عبر نماذج التواصل وطلب المشروع.</li>
                        <li>تستخدم البيانات للرد على الاستفسارات، إعداد العروض، وتحسين الخدمة.</li>
                        <li>لا نشارك بياناتك مع أطراف خارجية إلا عند الحاجة الفنية لتنفيذ الخدمة وبالقدر اللازم.</li>
                        <li>يمكنك طلب تحديث أو حذف بيانات التواصل عبر الواتساب أو صفحة التواصل.</li>
                        <li>نسجل عنوان IP ونوع المتصفح والصفحات المزارة لأغراض الإحصاء والحماية، ونحذف سجل الزيارات بعد 90 يوماً.</li>
                    </ul>
            </div>
        </div>
    </section>
@endsection
