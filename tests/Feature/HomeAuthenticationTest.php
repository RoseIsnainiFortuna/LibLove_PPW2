<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HomeAuthenticationTest extends TestCase
{
    public function test_homepage_shows_login_and_registration_forms_for_guests(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Temukan Buku Favoritmu')
            ->assertSee('href="'.url('/login').'"', false)
            ->assertDontSee('action="'.url('/login').'"', false)
            ->assertDontSee('action="'.url('/register').'"', false)
            ->assertDontSee('href="'.url('/register').'"', false);

        $this->get('/home')->assertRedirect('/');
    }

    public function test_fortify_authentication_pages_remain_available(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSeeText('Login')
            ->assertSee('action="'.url('/login').'"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('href="'.url('/register').'"', false);

        $this->get('/register')
            ->assertOk()
            ->assertSeeText('Registrasi')
            ->assertSee('action="'.url('/register').'"', false)
            ->assertSee('href="'.url('/login').'"', false);
    }

    public function test_login_and_registration_submit_to_fortify_with_validation_errors(): void
    {
        $this->from('/login')
            ->post('/login', [])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email', 'password']);

        $this->from('/register')
            ->post('/register', [])
            ->assertRedirect('/register')
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_authenticated_user_can_open_profile_dashboard(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('borrowings', function ($table) {
            $table->id();
            $table->unsignedBigInteger('book_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamp('borrowed_at');
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();
        });

        $user = new User([
            'name' => 'Roseif',
            'email' => 'roseif@example.test',
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSeeText('Dashboard Akun')
            ->assertSeeText('Anggota LibLove')
            ->assertSeeText('Roseif')
            ->assertSeeText('roseif@example.test');
    }

    public function test_dashboard_url_redirects_to_profile_for_authenticated_user(): void
    {
        $this->actingAs(new User([
            'name' => 'Roseif',
            'email' => 'roseif@example.test',
        ]))
            ->get('/dashboard')
            ->assertRedirect('/profile');
    }

    public function test_authentication_redirects_back_to_book_home(): void
    {
        $this->assertSame('/', config('fortify.home'));
    }

    public function test_regular_login_rejects_admin_accounts(): void
    {
        $this->createUsersTable();

        User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->from('/login')
            ->post('/login', ['email' => 'admin@example.test', 'password' => 'password'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_login_authenticates_admin_and_rejects_regular_users(): void
    {
        $this->createUsersTable();
        $this->createBooksTable();
        $this->createBorrowingsTable();

        User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        User::factory()->create([
            'email' => 'user@example.test',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $this->get('/admin/login')
            ->assertOk()
            ->assertSeeText('Login Admin');

        $this->get('/admin')
            ->assertRedirect('/admin/login');

        $this->from('/admin/login')
            ->post('/admin/login', ['email' => 'user@example.test', 'password' => 'password'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/admin/login', ['email' => 'admin@example.test', 'password' => 'password'])
            ->assertRedirect('/admin');

        $this->get('/admin')
            ->assertOk()
            ->assertSeeText('Dashboard Admin')
            ->assertSeeText('Admin LibLove')
            ->assertSeeText('Total koleksi buku')
            ->assertSeeText('Buku terbaru');

        $this->get('/profile')
            ->assertOk()
            ->assertSeeText('Admin LibLove')
            ->assertDontSeeText('Anggota LibLove');
    }

    public function test_only_admins_can_open_book_management_routes(): void
    {
        $this->createUsersTable();

        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/buku/create')
            ->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/buku/create')
            ->assertOk();
    }

    private function createUsersTable(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('users', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('remember_token')->nullable();
            $table->string('google_id')->nullable()->unique();
            $table->string('avatar')->nullable();
            $table->string('role')->default('user');
            $table->timestamps();
        });
    }

    private function createBooksTable(): void
    {
        Schema::create('books', function ($table) {
            $table->id();
            $table->string('judul');
            $table->string('penulis');
            $table->string('kategori');
            $table->unsignedSmallInteger('tahun')->nullable();
            $table->date('tgl_terbit')->nullable();
            $table->decimal('harga', 10, 2)->default(0);
            $table->string('status')->default('Tersedia');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    private function createBorrowingsTable(): void
    {
        Schema::create('borrowings', function ($table) {
            $table->id();
            $table->unsignedBigInteger('book_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamp('borrowed_at');
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();
        });
    }
}
