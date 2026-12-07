<?php

namespace Salekur\Enum\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Salekur\Enum\Tests\Fixtures\Status;
use Salekur\Enum\Tests\Fixtures\UserRole;

class EnumTest extends TestCase {
    public function testOptionsUseCustomLabelsAndGenerateTheRest(): void {
        $this->assertSame([
            'admin' => 'Administrator',
            'editor' => 'Content Editor',
            'viewer' => 'Viewer',
        ], UserRole::options());
    }

    public function testOptionsGenerateLabelsFromValues(): void {
        $this->assertSame([
            'in_progress' => 'In Progress',
            'read-only' => 'Read Only',
            'done' => 'Done',
        ], Status::options());
    }

    public function testGetReturnsTheLabel(): void {
        $this->assertSame('Administrator', UserRole::get('admin'));
        $this->assertSame('In Progress', Status::get(Status::IN_PROGRESS));
    }

    public function testGetThrowsAClearErrorForUnknownKeys(): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('"owner" is not a valid ' . UserRole::class . ' option');
        UserRole::get('owner');
    }

    public function testHas(): void {
        $this->assertTrue(UserRole::has('editor'));
        $this->assertFalse(UserRole::has('owner'));
    }

    public function testKeys(): void {
        $this->assertSame(['admin', 'editor', 'viewer'], UserRole::keys());
    }

    public function testLabels(): void {
        $this->assertSame(['Administrator', 'Content Editor', 'Viewer'], UserRole::labels());
    }

    public function testEachEnumKeepsItsOwnOptions(): void {
        $this->assertFalse(Status::has('admin'));
        $this->assertFalse(UserRole::has('done'));
    }
}
