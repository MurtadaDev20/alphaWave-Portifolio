<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ProjectRequest extends Model
{
    use SoftDeletes;

    public const TYPES = ['system' => 'نظام مخصص', 'website' => 'موقع شركة', 'ecommerce' => 'متجر إلكتروني', 'hosting' => 'استضافة وتشغيل'];

    public const STAGES = ['idea' => 'فكرة أولية', 'existing' => 'نظام قائم يحتاج تطوير', 'urgent' => 'احتياج عاجل'];

    protected $fillable = [
        'reference_number',
        'full_name',
        'company_name',
        'phone',
        'whatsapp',
        'email',
        'project_type',
        'project_status_type',
        'idea_description',
        'required_features',
        'user_types',
        'expected_users',
        'has_design',
        'has_domain',
        'has_hosting',
        'server_type',
        'budget',
        'timeline',
        'preferred_contact',
        'attachment_path',
        'status',
        'is_important',
        'assigned_to',
        'privacy_accepted',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'has_design' => 'boolean',
            'has_domain' => 'boolean',
            'has_hosting' => 'boolean',
            'is_important' => 'boolean',
            'privacy_accepted' => 'boolean',
        ];
    }

    /** WhatsApp link to the company number with this request written out, or null when no number is saved. */
    public function whatsappLink(): ?string
    {
        $url = whatsapp_url();

        if (! $url) {
            return null;
        }

        $has = array_keys(array_filter(['تصميم' => $this->has_design, 'دومين' => $this->has_domain, 'استضافة' => $this->has_hosting]));

        // Long texts are shortened because very long links fail to open. The panel keeps the full text.
        $lines = collect([
            'رقم الطلب' => $this->reference_number,
            'الاسم' => $this->full_name,
            'الهاتف' => $this->phone,
            'واتساب ثاني' => $this->whatsapp,
            'البريد' => $this->email,
            'الشركة' => $this->company_name,
            'نوع المشروع' => self::TYPES[$this->project_type] ?? $this->project_type,
            'المرحلة' => self::STAGES[$this->project_status_type] ?? $this->project_status_type,
            'الوصف' => Str::limit((string) $this->idea_description, 600),
            'المزايا المطلوبة' => Str::limit((string) $this->required_features, 300),
            'المستخدمون' => $this->user_types,
            'عدد المستخدمين' => $this->expected_users,
            'الميزانية' => $this->budget,
            'المدة' => $this->timeline,
            'متوفر عنده' => implode('، ', $has),
        ])->filter(fn ($value): bool => filled($value))->map(fn ($value, string $label): string => $label.': '.$value);

        return $url.'?text='.rawurlencode("طلب مشروع جديد من الموقع\n\n".$lines->implode("\n"));
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ProjectRequestNote::class);
    }
}
