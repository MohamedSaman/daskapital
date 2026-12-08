<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create an admin user. Prompts for name, email and password; never changes an existing user.';

    public function handle(): int
    {
        $name = text(
            label: 'Name',
            required: true,
            validate: fn (string $value) => $this->firstError('name', $value, ['string', 'max:255']),
        );

        $email = text(
            label: 'Email',
            required: true,
            validate: fn (string $value) => $this->firstError('email', $value, ['email:rfc', 'max:255', 'unique:users,email']),
        );

        $password = password(
            label: 'Password',
            required: true,
            validate: fn (string $value) => $this->firstError('password', $value, ['string', 'min:12', 'max:255']),
            hint: 'At least 12 characters.',
        );

        password(
            label: 'Confirm password',
            required: true,
            validate: fn (string $value) => $value === $password ? null : 'The passwords do not match.',
        );

        $user = new User;
        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'email_verified_at' => now(),
        ])->save();

        $this->components->info("Admin user {$user->email} created.");

        return self::SUCCESS;
    }

    /**
     * @param  array<int, string>  $rules
     */
    private function firstError(string $field, string $value, array $rules): ?string
    {
        $validator = Validator::make([$field => $value], [$field => $rules]);

        return $validator->fails() ? $validator->errors()->first($field) : null;
    }
}
