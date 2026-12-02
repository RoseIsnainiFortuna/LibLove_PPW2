<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class GoogleAdminRoleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'services.google.admin_email' => 'book-admin@example.test',
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('google_id')->nullable()->unique();
            $table->string('avatar')->nullable();
            $table->string('role')->default('user');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('remember_token')->nullable();
            $table->timestamps();
        });

        Bus::fake();
        Notification::fake();
    }

    public function test_configured_google_account_becomes_admin_and_can_manage_books(): void
    {
        $this->mockGoogleUser('book-admin@example.test');

        $this->get(route('google.callback'))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'book-admin@example.test',
            'role' => 'admin',
        ]);

        $this->get('/buku/create')->assertOk();
    }

    public function test_google_accounts_not_in_admin_allowlist_remain_regular_users(): void
    {
        $this->mockGoogleUser('reader@example.test');

        $this->get(route('google.callback'))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'reader@example.test',
            'role' => 'user',
        ]);

        $this->get('/buku/create')->assertForbidden();
    }

    public function test_allowlisted_existing_google_account_is_promoted_to_admin(): void
    {
        User::create([
            'name' => 'Book Admin',
            'email' => 'book-admin@example.test',
            'role' => 'user',
        ]);

        $this->mockGoogleUser('book-admin@example.test');

        $this->get(route('google.callback'))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'book-admin@example.test',
            'role' => 'admin',
        ]);

        $this->get('/buku/create')->assertOk();
    }

    private function mockGoogleUser(string $email): void
    {
        $googleUser = Mockery::mock(SocialiteUser::class);
        $googleUser->shouldReceive('getId')->andReturn('google-'.$email);
        $googleUser->shouldReceive('getName')->andReturn('Google Test User');
        $googleUser->shouldReceive('getEmail')->andReturn($email);
        $googleUser->shouldReceive('getAvatar')->andReturn(null);

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);
    }
}
