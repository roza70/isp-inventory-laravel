<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin-user';
    protected $description = 'Create the initial production administrator';
    public function handle(): int
    {
        $name = config('initial-admin.name');
        $email = config('initial-admin.email');
        $password = config('initial-admin.password');
        if (! $name || ! $email || ! $password) {
            $this->warn('Initial admin credentials are not configured. Skipping admin setup.');
            return self::SUCCESS;
        }
        $email = strtolower(trim($email));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('The initial admin email address is invalid.');
            return self::FAILURE;
        }
        if (strlen($password) < 12) {
            $this->error('The initial admin password must contain at least 12 characters.');
            return self::FAILURE;
        }
        if (User::where('email', $email)->exists()) {
            $this->info('An account with this email already exists. No changes were made.');
            return self::SUCCESS;
        }
        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = $password;
        $user->role = 'admin';
        $user->email_verified_at = now();
        $user->save();
        $this->info('Initial administrator account created successfully.');
        return self::SUCCESS;
    }
}

