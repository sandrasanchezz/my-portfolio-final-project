<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('portfolio:owner {--if-missing}', function () {
    if (DB::table('portfolio_owners')->where('id', 1)->exists()) {
        if ($this->option('if-missing')) {
            return 0;
        }
        $this->error('An owner already exists. Sign in with that account.');
        return 1;
    }
    $details = [
        'name' => $this->ask('Name'),
        'email' => $this->ask('Email'),
        'password' => $this->secret('Password (at least 12 characters)'),
    ];
    $check = validator($details, [
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:255|unique:users',
        'password' => 'required|string|min:12|max:72',
    ]);
    if ($check->fails()) {
        $this->error($check->errors()->first());
        return 1;
    }
    DB::transaction(function () use ($details) {
        // The starter User model hashes the password before saving it.
        $owner = User::create($details);
        $owner->markEmailAsVerified();
        DB::table('portfolio_owners')->insert(['id' => 1, 'user_id' => $owner->id]);
    });
    $this->info('Owner created. Open /login.');
})->purpose('Create the single portfolio owner');
