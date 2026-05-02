<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class NewDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Manufacturing Stages permissions
        try {
            DB::table('permissions')->delete();
            $this->command->info('Permissions deleted successfully');
            // Step 2: Reset the auto-increment ID
            DB::statement('ALTER TABLE permissions AUTO_INCREMENT = 1');
            $this->command->info('Permissions auto-increment ID reset successfully');
            // Step 3: Seed the permissions
            $this->call([
                PermissionSeeder::class,
            ]);
            $this->command->info('Permissions seeded successfully');

            // // Step 4: Assign the permissions to the user
            $user = User::where('email', 'admin@app.com')->first();
            $role = Role::findByName('SuperAdmin', 'web')->first();
            $role->syncPermissions(Permission::where('guard_name', 'web')->get());
            $user->assignRole($role);
            $this->command->info('Permissions assigned to the user successfully');

            // Clear all tables related to the page
            DB::table('pages')->delete();
            DB::statement('ALTER TABLE pages AUTO_INCREMENT = 1');
            $this->command->info('Pages deleted successfully');

            DB::table('page_sections')->delete();
            DB::statement('ALTER TABLE page_sections AUTO_INCREMENT = 1');
            $this->command->info('Page sections deleted successfully');

            DB::table('section_blocks')->delete();
            DB::statement('ALTER TABLE section_blocks AUTO_INCREMENT = 1');
            $this->command->info('Section blocks deleted successfully');

            DB::table('block_contents')->delete();
            DB::statement('ALTER TABLE block_contents AUTO_INCREMENT = 1');
            $this->command->info('Block contents deleted successfully');

            $this->call([
                PageSeeder::class,
                PageSectionSeeder::class,
                SectionBlockSeeder::class,
                BlockContentSeederUpdated::class,
            ]);
            $this->command->info('New data seeded successfully');

            Artisan::call('block-contents:process-transformations --force');
            $this->command->info('Block contents processed successfully');

            Artisan::call('optimize:clear');
            $this->command->info('Optimized:clear successfully');

            $this->command->info('New data seeded successfully');
        } catch (\Throwable $th) {
            //throw $th;
            $this->command->error($th->getMessage());
            Log::error('New data seeding failed', [
                'error' => $th->getMessage(),
                'trace' => $th->getTraceAsString()
            ]);
        }
    }
}
