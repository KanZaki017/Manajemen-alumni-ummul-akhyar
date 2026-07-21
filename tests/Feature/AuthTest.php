<?php
 
namespace Tests\Feature;
 
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
 
class AuthTest extends TestCase
{
    use RefreshDatabase;
 
    protected function setUp(): void
    {
        parent::setUp();
 
        // Create an admin user following the rule: password is last 6 characters of username ('admin' -> 'admin')
        User::create([
            'nama' => 'Dhea Amanda Januareta',
            'username' => '22183207032',
            'password' => Hash::make('207032'),
            'role' => 'admin',
        ]);
 
        // Create an alumni user following the rule: password is last 6 digits of Username ('2233445566' -> '445566')
        User::create([
            'nama' => 'Budi Santoso',
            'username' => '2233445566',
            'password' => Hash::make('445566'),
            'role' => 'alumni',
        ]);
    }
 
    /**
     * Test login page is accessible.
     */
    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang');
    }
 
    /**
     * Test login fails with unregistered username.
     */
    public function test_login_fails_with_unregistered_username(): void
    {
        $response = $this->post('/login', [
            'username' => 'nonexistent',
            'password' => 'somepassword',
        ]);
 
        $response->assertSessionHasErrors([
            'username' => 'tidak dapat login karena username belum terdaftar',
        ]);
    }
 
    /**
     * Test login fails with incorrect password.
     */
    public function test_login_fails_with_incorrect_password(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'wrongpassword',
        ]);
 
        $response->assertSessionHasErrors([
            'password' => 'Password yang Anda masukkan salah.',
        ]);
    }
 
    /**
     * Test login succeeds for admin with username and corrected password.
     */
    public function test_login_succeeds_for_admin(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin',
        ]);
 
        $response->assertRedirect('/alumni');
        $this->assertAuthenticatedAs(User::where('username', 'admin')->first());
        $response->assertSessionHas('success', 'Selamat datang, Administrator');
    }
 
    /**
     * Test login succeeds for alumni with NISN and last 6 digits password.
     */
    public function test_login_succeeds_for_alumni_with_nisn(): void
    {
        $response = $this->post('/login', [
            'username' => '2233445566',
            'password' => '445566',
        ]);
 
        $response->assertRedirect('/alumni');
        $this->assertAuthenticatedAs(User::where('username', '2233445566')->first());
        $response->assertSessionHas('success', 'Selamat datang, Budi Santoso');
    }
}
