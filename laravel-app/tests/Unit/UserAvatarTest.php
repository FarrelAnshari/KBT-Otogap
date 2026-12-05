<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;

class UserAvatarTest extends TestCase
{
    public function test_has_custom_avatar_detects_empty_and_set_paths(): void
    {
        $withoutAvatar = new User(['name' => 'Farrel', 'avatar' => null]);
        $emptyAvatar = new User(['name' => 'Farrel', 'avatar' => '']);
        $withAvatar = new User(['name' => 'Farrel', 'avatar' => 'avatars/sample.jpg']);

        $this->assertFalse($withoutAvatar->hasCustomAvatar());
        $this->assertFalse($emptyAvatar->hasCustomAvatar());
        $this->assertTrue($withAvatar->hasCustomAvatar());
    }

    public function test_avatar_url_resolves_local_storage_external_url_and_fallback(): void
    {
        $fallbackUser = new User(['name' => 'Budi Santoso', 'avatar' => null]);
        $this->assertStringContainsString('https://ui-avatars.com/api/?name=Budi+Santoso', $fallbackUser->avatar_url);

        $localUser = new User(['name' => 'Budi Santoso', 'avatar' => 'avatars/sample.jpg']);
        $this->assertStringEndsWith('/storage/avatars/sample.jpg', $localUser->avatar_url);

        $externalUser = new User(['name' => 'Budi Santoso', 'avatar' => 'https://cdn.example.com/photo.png']);
        $this->assertSame('https://cdn.example.com/photo.png', $externalUser->avatar_url);
    }
}
