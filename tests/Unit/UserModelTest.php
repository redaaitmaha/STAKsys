<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_avatar_url_returns_storage_path_when_avatar_exists(): void
    {
        $user = User::factory()->create(['avatar' => 'photo.jpg', 'name' => 'John Doe']);

        $this->assertStringContainsString('storage/avatars/photo.jpg', $user->avatarUrl());
    }

    public function test_avatar_url_returns_ui_avatars_fallback(): void
    {
        $user = User::factory()->create(['avatar' => null, 'name' => 'John Doe']);

        $url = $user->avatarUrl();

        $this->assertStringContainsString('ui-avatars.com', $url);
        $this->assertStringContainsString('John+Doe', $url);
        $this->assertStringContainsString('e85416', $url);
    }

    public function test_logo_url_returns_storage_path_when_logo_exists(): void
    {
        $user = User::factory()->create(['logo' => 'brand.png']);

        $this->assertStringContainsString('storage/logos/brand.png', $user->logoUrl());
    }

    public function test_logo_url_falls_back_to_avatar_url(): void
    {
        $user = User::factory()->create(['logo' => null, 'avatar' => null, 'name' => 'Jane']);

        $this->assertSame($user->avatarUrl(), $user->logoUrl());
    }

    public function test_logo_path_returns_null_when_no_logo(): void
    {
        $user = User::factory()->create(['logo' => null]);

        $this->assertNull($user->logoPath());
    }

    public function test_logo_path_returns_absolute_path(): void
    {
        $user = User::factory()->create(['logo' => 'brand.png']);

        $path = $user->logoPath();

        $this->assertNotNull($path);
        $this->assertStringContainsString('brand.png', $path);
        $this->assertStringContainsString('logos', $path);
    }

    public function test_brand_initials_from_brand_name(): void
    {
        $user = User::factory()->create(['brand_name' => 'Reda Studio', 'name' => 'John']);

        $this->assertSame('RS', $user->brandInitials());
    }

    public function test_brand_initials_falls_back_to_user_name(): void
    {
        $user = User::factory()->create(['brand_name' => null, 'name' => 'Alice Bob']);

        $this->assertSame('AB', $user->brandInitials());
    }

    public function test_brand_initials_caps_at_two_letters(): void
    {
        $user = User::factory()->create(['brand_name' => 'A Very Long Brand Name Here']);

        $this->assertSame('AV', $user->brandInitials());
    }

    public function test_brand_initials_returns_s_for_empty(): void
    {
        $user = User::factory()->create(['brand_name' => '', 'name' => '']);

        $this->assertSame('S', $user->brandInitials());
    }

    public function test_currency_code_defaults_to_mad(): void
    {
        $user = User::factory()->create(['currency' => '']);

        $this->assertSame('MAD', $user->currencyCode());
    }

    public function test_currency_code_uppercases(): void
    {
        $user = User::factory()->create(['currency' => 'usd']);

        $this->assertSame('USD', $user->currencyCode());
    }

    public function test_password_is_hashed(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        $this->assertNotSame('secret123', $user->password);
        $this->assertTrue(password_verify('secret123', $user->password));
    }
}
