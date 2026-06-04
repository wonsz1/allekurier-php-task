<?php

namespace App\Tests\Unit\Core\User\Domain;

use App\Core\User\Domain\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function test_new_user_is_inactive_by_default(): void
    {
        $user = new User('user@example.com');

        self::assertFalse($user->getIsActive());
    }
}
