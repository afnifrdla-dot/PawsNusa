<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public function test_role_is_mass_assignable(): void
    {
        $user = new User(['role' => 'admin']);

        $this->assertSame('admin', $user->role);
    }
}
