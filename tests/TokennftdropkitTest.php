<?php
/**
 * Tests for TokenNFTDropKit
 */

use PHPUnit\Framework\TestCase;
use Tokennftdropkit\Tokennftdropkit;

class TokennftdropkitTest extends TestCase {
    private Tokennftdropkit $instance;

    protected function setUp(): void {
        $this->instance = new Tokennftdropkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokennftdropkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
