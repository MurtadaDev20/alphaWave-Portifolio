<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\Counter;
use App\Models\Faq;
use App\Models\HostingRequest;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectRequest;
use App\Models\Service;
use App\Models\SocialLink;
use App\Models\Subscriber;
use App\Models\System;
use App\Models\TeamMember;
use App\Models\Technology;
use App\Models\Testimonial;
use App\Models\User;
use App\Policies\ContactMessagePolicy;
use App\Policies\CounterPolicy;
use App\Policies\FaqPolicy;
use App\Policies\HostingRequestPolicy;
use App\Policies\MenuPolicy;
use App\Policies\PagePolicy;
use App\Policies\ProjectCategoryPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\ProjectRequestPolicy;
use App\Policies\ServicePolicy;
use App\Policies\SocialLinkPolicy;
use App\Policies\SubscriberPolicy;
use App\Policies\SystemPolicy;
use App\Policies\TeamMemberPolicy;
use App\Policies\TechnologyPolicy;
use App\Policies\TestimonialPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Project::class => ProjectPolicy::class,
        ProjectCategory::class => ProjectCategoryPolicy::class,
        Technology::class => TechnologyPolicy::class,
        Service::class => ServicePolicy::class,
        System::class => SystemPolicy::class,
        Testimonial::class => TestimonialPolicy::class,
        TeamMember::class => TeamMemberPolicy::class,
        Faq::class => FaqPolicy::class,
        Page::class => PagePolicy::class,
        Menu::class => MenuPolicy::class,
        ProjectRequest::class => ProjectRequestPolicy::class,
        ContactMessage::class => ContactMessagePolicy::class,
        HostingRequest::class => HostingRequestPolicy::class,
        Counter::class => CounterPolicy::class,
        SocialLink::class => SocialLinkPolicy::class,
        Subscriber::class => SubscriberPolicy::class,
        User::class => UserPolicy::class,
    ];
}