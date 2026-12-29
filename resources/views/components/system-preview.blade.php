{{-- Illustration of the kind of screen we build. The rows are sample data, and the caption says so. --}}
<figure class="rounded-2xl border border-brand-border bg-brand-card">
    <div class="flex items-center justify-between border-b border-brand-border px-5 py-4">
        <span class="font-semibold text-brand-white">المخزن</span>
        <span class="rounded-lg bg-brand-primary/15 px-3 py-1 text-sm text-brand-glow">جرد اليوم</span>
    </div>
    <div class="px-5">
        <table class="w-full text-right">
            <thead class="text-sm text-brand-muted">
                <tr><th class="py-3 font-medium">المادة</th><th class="py-3 font-medium">الكمية</th><th class="py-3 font-medium">الحالة</th></tr>
            </thead>
            <tbody class="text-brand-white">
                @foreach ([['زيت طبخ 1 لتر', 184, true], ['رز 5 كيلو', 96, true], ['شاي 450 غم', 7, false], ['سكر 1 كيلو', 210, true], ['معجون طماطة', 12, false]] as [$item, $quantity, $ok])
                    <tr class="border-t border-brand-border">
                        <td class="py-3.5">{{ $item }}</td>
                        <td class="py-3.5 tabular-nums">{{ $quantity }}</td>
                        <td class="py-3.5"><span class="{{ $ok ? 'text-brand-glow' : 'font-semibold text-brand-white' }}">{{ $ok ? 'متوفر' : 'اطلب الآن' }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <figcaption class="border-t border-brand-border px-5 py-3 text-sm text-brand-muted">نموذج شاشة من نظام إدارة المخازن، ببيانات تجريبية</figcaption>
</figure>
