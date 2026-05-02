<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Users']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Users']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Users']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Users']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Users']);

        // Role permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Roles']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Roles']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Roles']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Roles']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Roles']);

        // Article permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Articles']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Articles']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Articles']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Articles']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Articles']);

        // Category permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Categories']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Categories']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Categories']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Categories']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Categories']);

        // FAQ permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Faqs']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Faqs']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Faqs']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Faqs']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Faqs']);

        // Page permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Pages']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Pages']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Pages']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Pages']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Pages']);

        // Page Section permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Page Sections']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Page Sections']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Page Sections']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Page Sections']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Page Sections']);

        // Section Block permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Section Blocks']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Section Blocks']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Section Blocks']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Section Blocks']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Section Blocks']);

        // Block Content permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Block Contents']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Block Contents']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Block Contents']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Block Contents']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Block Contents']);

        // System Message Key permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View System Message Keys']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update System Message Keys']);

        // Contact Request permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Contact Requests']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Contact Requests']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Contact Requests']);

        // Manufacturing Stages permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Manufacturing Stages']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Manufacturing Stages']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Manufacturing Stages']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Manufacturing Stages']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Manufacturing Stages']);

        // Manufacturing Stage Galleries permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Manufacturing Stage Galleries']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Manufacturing Stage Galleries']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Manufacturing Stage Galleries']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Manufacturing Stage Galleries']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Manufacturing Stage Galleries']);

        // Team Members permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Team Members']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Team Members']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Team Members']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Team Members']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Team Members']);

        // Products permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Products']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Products']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Products']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Products']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Products']);

        // Our Services permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Our Services']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Our Services']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Our Services']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Our Services']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Our Services']);

        // Testimonials permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Testimonials']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Testimonials']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Testimonials']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Testimonials']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Testimonials']);

        // Settings Levels permissions
        Permission::create(['guard_name' => 'web', 'name' => 'View Settings Levels']);
        Permission::create(['guard_name' => 'web', 'name' => 'Create Settings Levels']);
        Permission::create(['guard_name' => 'web', 'name' => 'Update Settings Levels']);
        Permission::create(['guard_name' => 'web', 'name' => 'Delete Settings Levels']);
        Permission::create(['guard_name' => 'web', 'name' => 'Restore Settings Levels']);
    }
}
