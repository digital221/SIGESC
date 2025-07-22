<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class FixUserRoles extends Command
{
    protected $signature = 'user:fix-roles {email : The email of the user to fix}';
    protected $description = 'Fix user roles and permissions';

    public function handle()
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email {$email} not found");
            return 1;
        }

        // Get the admin role, create it if it doesn't exist
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        
        // Get the approve_cards permission, create it if it doesn't exist
        $approveCardsPermission = Permission::firstOrCreate(['name' => 'approve_cards']);
        
        // Make sure the admin role has the approve_cards permission
        if (!$adminRole->hasPermissionTo('approve_cards')) {
            $adminRole->givePermissionTo($approveCardsPermission);
            $this->info("Added 'approve_cards' permission to admin role");
        }
        
        // Assign the admin role to the user
        if (!$user->hasRole('admin')) {
            $user->assignRole('admin');
            $this->info("Assigned admin role to user");
        } else {
            $this->info("User already has admin role");
        }
        
        // Clear the permission cache
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        $this->info("Permission cache cleared");
        
        // Check if the user now has the correct permissions
        $this->info("\nUser Permissions Status:");
        $this->info("- Has admin role: " . ($user->hasRole('admin') ? 'Yes' : 'No'));
        $this->info("- Can approve cards: " . ($user->can('approve_cards') ? 'Yes' : 'No'));
        
        $this->info("\nAll roles assigned to user:");
        foreach ($user->getRoleNames() as $roleName) {
            $this->info("- {$roleName}");
        }
        
        $this->info("\nAll permissions for user:");
        foreach ($user->getAllPermissions() as $permission) {
            $this->info("- {$permission->name}");
        }
        
        return 0;
    }
}
