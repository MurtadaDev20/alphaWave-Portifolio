<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\ContactMessageResource\Pages\ListContactMessages;
use App\Filament\Resources\FaqResource\Pages\ListFaqs;
use App\Filament\Resources\ProjectResource\Pages\EditProject;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private const PRIVATE = ['/admin/contact-messages', '/admin/project-requests', '/admin/hosting-requests', '/admin/users'];

    private function actingAsRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        return $user;
    }

    public static function roles(): array
    {
        return [
            'super admin' => ['super_admin', ['/admin', '/admin/projects', '/admin/manage-settings', ...self::PRIVATE], []],
            'content manager' => ['content_manager', ['/admin', '/admin/projects', '/admin/manage-settings'], self::PRIVATE],
            'editor' => ['editor', ['/admin', '/admin/projects'], [...self::PRIVATE, '/admin/manage-settings']],
            'sales' => ['sales', ['/admin', '/admin/contact-messages', '/admin/project-requests'], ['/admin/users', '/admin/projects', '/admin/manage-settings']],
            'viewer' => ['viewer', ['/admin', '/admin/projects'], [...self::PRIVATE, '/admin/projects/create', '/admin/manage-settings']],
        ];
    }

    #[DataProvider('roles')]
    public function test_each_role_only_reaches_its_own_pages(string $role, array $allowed, array $denied): void
    {
        $this->actingAsRole($role);

        foreach ($allowed as $path) {
            $this->get($path)->assertOk();
        }

        foreach ($denied as $path) {
            $this->get($path)->assertForbidden();
        }
    }

    public function test_guests_and_users_without_a_role_are_kept_out(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_viewer_cannot_delete_in_bulk(): void
    {
        $this->actingAsRole('viewer');

        Livewire::test(ListFaqs::class)->assertTableBulkActionHidden('delete');
        $this->assertFalse(auth()->user()->can('deleteAny', Faq::class));
    }

    public function test_message_actions_need_update_permission(): void
    {
        $message = ContactMessage::query()->create(['name' => 'a', 'email' => 'a@example.com', 'subject' => 's', 'message' => 'm']);
        $reader = User::factory()->create();
        $reader->givePermissionTo('view contact_message');
        $this->actingAs($reader);

        Livewire::test(ListContactMessages::class)->assertTableActionHidden('markRead', $message)->assertTableActionHidden('archive', $message);
    }

    public function test_only_super_admins_hand_out_roles_or_touch_super_admins(): void
    {
        $manager = User::factory()->create();
        $manager->givePermissionTo('view user', 'create user', 'update user', 'delete user');
        $this->actingAs($manager);
        $admin = User::role('super_admin')->first();

        $this->assertFalse($manager->can('update', $admin));
        $this->assertFalse($manager->can('delete', $admin));
        Livewire::test(CreateUser::class)->assertFormFieldIsHidden('roles');
    }

    public function test_nobody_deletes_their_own_account(): void
    {
        $admin = $this->actingAsRole('super_admin');

        Livewire::test(ListUsers::class)->assertTableActionHidden('delete', $admin);
    }

    public function test_weak_passwords_are_refused(): void
    {
        $this->actingAsRole('super_admin');

        Livewire::test(CreateUser::class)->fillForm(['name' => 'x', 'email' => 'x@example.com', 'password' => '12345678'])
            ->call('create')->assertHasFormErrors(['password']);
        Livewire::test(CreateUser::class)->fillForm(['name' => 'x', 'email' => 'x@example.com', 'password' => 'Strong-pass-99'])
            ->call('create')->assertHasNoFormErrors();
        $this->assertTrue(Hash::check('Strong-pass-99', User::query()->where('email', 'x@example.com')->first()->password));
    }

    public function test_seeding_again_keeps_the_admin_password(): void
    {
        $admin = User::query()->where('email', config('alphawave.admin.email'))->first();
        $this->assertFalse(Hash::check('Admin@12345', $admin->password));
        $hash = $admin->password;

        $this->seed(AdminUserSeeder::class);

        $this->assertSame($hash, $admin->fresh()->password);
    }

    public function test_settings_page_saves_what_the_site_shows(): void
    {
        $this->actingAsRole('super_admin');

        Livewire::test(ManageSettings::class)->fillForm(['phone' => '0770 999 8888', 'primary_color' => '#112233'])->call('save')->assertHasNoFormErrors();
        $this->get('/contact')->assertSee('0770 999 8888')->assertSee('17 34 51');
        Livewire::test(ManageSettings::class)->fillForm(['primary_color' => 'red;}'])->call('save')->assertHasFormErrors(['primary_color']);
    }

    public function test_seeded_project_can_be_saved_from_the_panel(): void
    {
        $this->actingAsRole('super_admin');

        Livewire::test(EditProject::class, ['record' => Project::query()->first()->getRouteKey()])->call('save')->assertHasNoFormErrors();
    }
}
