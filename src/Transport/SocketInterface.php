<?php
declare(strict_types=1);

namespace ArmaRcon\Transport;

interface SocketInterface
{
    public function open(): void;

    /**
     * @param string $data
     */
    public function send(string $data): void;

    /**
     * Receive datagram. Returns null on timeout.
     */
    public function receive(int $timeoutSec): ?string;

    public function close(): void;
}
