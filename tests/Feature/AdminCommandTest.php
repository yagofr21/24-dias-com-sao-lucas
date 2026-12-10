<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('creates an administrator interactively with a hashed password', function () {
    $this->artisan('app:create-admin')->expectsQuestion('Nome', 'Responsável')
        ->expectsQuestion('E-mail', 'RESPONSAVEL@example.test')
        ->expectsQuestion('Senha (mínimo 12 caracteres)', 'senha-exclusiva-teste-123')
        ->expectsQuestion('Confirme a senha', 'senha-exclusiva-teste-123')
        ->assertSuccessful();
    $user = User::where('email', 'responsavel@example.test')->firstOrFail();
    expect($user->is_admin)->toBeTrue();
    expect(Hash::check('senha-exclusiva-teste-123', $user->password))->toBeTrue();
    expect($user->password)->not->toBe('senha-exclusiva-teste-123');
});

it('does not create an administrator with a weak or mismatched password', function () {
    $this->artisan('app:create-admin')->expectsQuestion('Nome', 'Responsável')
        ->expectsQuestion('E-mail', 'responsavel@example.test')
        ->expectsQuestion('Senha (mínimo 12 caracteres)', 'curta')
        ->expectsQuestion('Confirme a senha', 'outra')->assertFailed();
    expect(User::count())->toBe(0);
});
