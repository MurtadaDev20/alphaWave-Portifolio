@props(['action'])

{{-- Shared by every public form: CSRF, honeypot, result message and privacy consent. --}}
<div id="form" {{ $attributes->merge(['class' => 'card-tech sm:p-8']) }}>
    @if (session('success'))
        <p role="status" class="mb-6 rounded-xl bg-brand-primary/15 p-4 font-medium text-brand-glow">{{ session('success') }}</p>
        @if (session('whatsapp_link'))
            {{-- Opens by itself; the button stays for visitors who come back or have scripts off. --}}
            <a href="{{ session('whatsapp_link') }}" x-data x-init="window.location.assign($el.href)" rel="noopener" class="btn-primary mb-6 w-full">فتح واتساب وإرسال الطلب</a>
        @endif
    @endif

    @if ($errors->any())
        <p role="alert" class="mb-6 rounded-xl bg-red-500/10 p-4 text-red-200">
            {{ $errors->has('website') ? $errors->first('website') : 'لم يُرسل النموذج. راجع الحقول المؤشرة بالأحمر ثم أعد الإرسال.' }}
        </p>
    @endif

    <form action="{{ $action }}" method="POST" class="grid gap-5 md:grid-cols-2">
        @csrf
        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

        {{ $slot }}

        <div class="md:col-span-2">
            <label class="flex items-start gap-3 text-sm leading-6 text-brand-muted">
                <input name="privacy_accepted" value="1" type="checkbox" required @checked(old('privacy_accepted')) class="mt-1 rounded border-brand-primary/40 bg-brand-dark text-brand-primary focus:ring-brand-primary">
                <span>أوافق على <a href="{{ route('privacy') }}" target="_blank" class="text-brand-glow underline underline-offset-4">سياسة الخصوصية</a></span>
            </label>
            @error('privacy_accepted') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary md:col-span-2">{{ $submit }}</button>
    </form>
</div>
