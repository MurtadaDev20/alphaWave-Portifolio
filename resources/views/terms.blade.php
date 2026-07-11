@extends('layouts.app')

@section('content')
    <section class="section-padding">
        <div class="mx-auto max-w-4xl">
            <x-breadcrumb :items="[['label' => __('messages.pages.terms')]]" class="mb-8" />
            <div class="card-tech">
                <h1 class="text-3xl font-bold text-white">{{ __('messages.pages.terms') }}</h1>
                <div class="prose prose-invert mt-6 max-w-none prose-p:leading-8 prose-li:leading-8">
                    <p>{{ $page?->content ?? 'استخدامك لموقع ALPHAWAVE TECH يعني موافقتك على أن المحتوى تعريفي وأن الالتزامات النهائية تصدر ضمن اتفاق مستقل.' }}</p>
                    <ul>
                        <li>المعلومات المعروضة في الموقع تعريفية ولا تعد عرضاً ملزماً دون اتفاق مكتوب.</li>
                        <li>تختلف مدة وتكلفة المشاريع حسب النطاق، التكاملات، وحجم الدعم المطلوب.</li>
                        <li>تسليم الملفات، الصلاحيات، والدعم يتم وفق بنود العرض أو العقد المتفق عليه.</li>
                        <li>يمنع استخدام محتوى الموقع أو الهوية دون إذن مسبق من ALPHAWAVE TECH.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
