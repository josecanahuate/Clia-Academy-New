<?php

use App\Models\User;
use Database\Seeders\CatalogosSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->beforeEach(function () {
    $this->seed(CatalogosSeeder::class);
    Storage::fake('local');
    Storage::fake('public');
    Mail::fake();
    $this->withoutVite();
})->in('Feature');

function admin(array $datos = []): User
{
    return User::factory()->admin()->create($datos);
}

function estudiante(array $datos = []): User
{
    return User::factory()->estudiante()->create($datos);
}
