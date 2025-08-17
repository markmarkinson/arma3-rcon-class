<?php
declare(strict_types=1);

namespace ArmaRcon\Transport;

use ArmaRcon\Exception\ConnectionException;

final class UdpSocket implements SocketInterface
{
    /** @var resource|null */
    private $handle = null;

    public function __construct(
        private string $host,
        private int $port,
        private int $timeoutSec = 2
    ) {}

    public function open(): void
    {
        if ($this->handle !== null) { return; }
        $addr = sprintf('udp://%s:%d', $this->host, $this->port);
        $errno = 0; $errstr = '';
        $this->handle = @stream_socket_client($addr, $errno, $errstr, $this->timeoutSec);
        if (!is_resource($this->handle)) {
            $this->handle = null;
            throw new ConnectionException(sprintf('Failed to open UDP socket to %s:%d (%s)', $this->host, $this->port, $errstr));
        }
        stream_set_timeout($this->handle, $this->timeoutSec);
        stream_set_blocking($this->handle, true);
    }

    public function send(string $data): void
    {
        if (!is_resource($this->handle)) {
            throw new ConnectionException('Socket not open.');
        }
        $bytes = @fwrite($this->handle, $data);
        if ($bytes === false || $bytes !== strlen($data)) {
            throw new ConnectionException('Failed to send datagram.');
        }
    }

    public function receive(int $timeoutSec): ?string
    {
        if (!is_resource($this->handle)) {
            throw new ConnectionException('Socket not open.');
        }
        stream_set_timeout($this->handle, $timeoutSec);
        $data = @fread($this->handle, 8192);
        $meta = stream_get_meta_data($this->handle);
        if ($data === '' && $meta['timed_out']) {
            return null;
        }
        return $data === '' ? null : $data;
    }

    public function close(): void
    {
        if (is_resource($this->handle)) {
            @fclose($this->handle);
        }
        $this->handle = null;
    }
}
