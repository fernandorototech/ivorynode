<?php
/**
 * Tests for ivorynode
 */

use PHPUnit\Framework\TestCase;
use Ivorynode\Ivorynode;

class IvorynodeTest extends TestCase {
    private Ivorynode $instance;

    protected function setUp(): void {
        $this->instance = new Ivorynode(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ivorynode::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
