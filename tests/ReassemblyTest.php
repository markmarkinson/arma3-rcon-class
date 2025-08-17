<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use ArmaRcon\RconClient;
use ArmaRcon\Transport\SocketInterface;
use ArmaRcon\Packet;

final class ReassemblyTest extends TestCase
{
    public function testMultipartReassembly(): void
    {
        $mock = new class implements SocketInterface {
            private array $out = [];
            private int $i = 0;
            public function open(): void {}
            public function send(string $data): void { $this->out[] = $data; }
            public function receive(int $timeoutSec): ?string {
                // First call: login ack
                if ($this->i++ === 0) {
                    return Packet::build("\x00\x01");
                }
                // Next, after command(), respond with 2-part message for seq=0
                if ($this->i++ === 1) {
                    return Packet::build("\x01\x00\x00\x02\x00Hello ");
                }
                return Packet::build("\x01\x00\x00\x02\x01World");
            }
            public function close(): void {}
        };

        $client = new RconClient('127.0.0.1', 2302, 1, $mock);
        $client->connect('pass');
        $resp = $client->command('players', 1);
        $this->assertSame('Hello World', $resp);
    }
}
