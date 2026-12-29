<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $resources = [
            'project',
            'project_category',
            'technology',
            'service',
            'system',
            'testimonial',
            'team_member',
            'faq',
            'page',
            'menu',
            'project_request',
            'contact_message',
            'hosting_request',
            'counter',
            'social_link',
            'subscriber',
            'user',
        ];

        $actions = ['view', 'create', 'update', 'delete', 'restore', 'force_delete', 'publish', 'export'];

        foreach ($resources as $resource) {
            foreach ($actions as $action) {
                Permission::findOrCreate("{$action} {$resource}");
            }
        }

        Permission::findOrCreate('manage_settings');

        $superAdmin = Role::findOrCreate('super_admin');
        $contentManager = Role::findOrCreate('content_manager');
        $sales = Role::findOrCreate('sales');
        $editor = Role::findOrCreate('editor');
        $viewer = Role::findOrCreate('viewer');

        $superAdmin->syncPermissions(Permission::all());

        $contentManager->syncPermissions(Permission::whereIn('name', Permission::query()
            ->where(fn ($query) => $query
                ->where('name', 'like', '% project')
                ->orWhere('name', 'like', '% project_category')
                ->orWhere('name', 'like', '% technology')
                ->orWhere('name', 'like', '% service')
                ->orWhere('name', 'like', '% system')
                ->orWhere('name', 'like', '% testimonial')
                ->orWhere('name', 'like', '% team_member')
                ->orWhere('name', 'like', '% faq')
                ->orWhere('name', 'like', '% page')
                ->orWhere('name', 'like', '% menu')
                ->orWhere('name', 'like', '% counter')
                ->orWhere('name', 'like', '% social_link'))
            ->pluck('name')
            ->push('manage_settings')
            ->all())->get());

        $sales->syncPermissions(Permission::where(function ($query): void {
            $query->where('name', 'like', '% project_request')
                ->orWhere('name', 'like', '% contact_message')
                ->orWhere('name', 'like', '% hosting_request')
                ->orWhere('name', 'like', 'view subscriber')
                ->orWhere('name', 'like', 'export subscriber');
        })->get());

        // Editors and viewers work on site content only: no customer requests, messages, subscribers or accounts.
        $private = ['project_request', 'contact_message', 'hosting_request', 'subscriber', 'user'];
        $content = array_diff($resources, $private);

        $editor->syncPermissions($this->permissionNames(['view', 'create', 'update', 'publish'], $content));
        $viewer->syncPermissions($this->permissionNames(['view'], $content));
    }

    private function permissionNames(array $actions, array $resources): array
    {
        return collect($actions)->crossJoin($resources)->map(fn (array $pair): string => implode(' ', $pair))->all();
    }
}
