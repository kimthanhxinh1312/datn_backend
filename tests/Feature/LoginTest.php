<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_kimthanh_can_login_with_admin_password()
    {
        // 1️⃣ Tạo user kimthanh
        $user = User::factory()->create([
            'name' => 'kimthanh',
            'email' => 'kimthanh@example.com',
            'password' => bcrypt('admin'),
        ]);

        // 2️⃣ Gửi request login
        $response = $this->post('/login', [
            'email' => 'kimthanh@example.com',
            'password' => 'admin',
        ]);

        // 3️⃣ Login thành công → redirect
        $response->assertStatus(302);

        // 4️⃣ Xác nhận đã đăng nhập
        $this->assertAuthenticatedAs($user);
    }
}
