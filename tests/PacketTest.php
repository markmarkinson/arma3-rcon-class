<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use ArmaRcon\Packet;
use ArmaRcon\Exception\ProtocolException;

final class PacketTest extends TestCase
{
    public function testBuildAndParseRoundTrip(): void
    {
        $payload = "\x01\x00players";
        $packet = Packet::build($payload);
        $this->assertSame($payload, Packet::parse($packet));
    }

    public function testParseRejectsShort(): void
    {
        $this->expectException(ProtocolException::class);
        Packet::parse('short');
    }

    public function testParseRejectsCrc(): void
    {
        $payload = "\x01\x00status";
        $packet = Packet::build($payload);
        // corrupt one byte
        $packet[10] = chr(ord($packet[10]) ^ 0xFF);
        $this->expectException(ProtocolException::class);
        Packet::parse($packet);
    }
}
