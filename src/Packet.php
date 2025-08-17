<?php
declare(strict_types=1);

namespace ArmaRcon;

use ArmaRcon\Exception\ProtocolException;

/**
 * Packet encoder/decoder for BE RCon v2.
 * Header: 'B'(0x42) 'E'(0x45) | 4-byte CRC32(payload) | 0xFF
 */
final class Packet
{
    /**
     * Build a full datagram including header.
     */
    public static function build(string $payload): string
    {
        $crc = crc32($payload);
        // Header: 'B','E', little-endian 4-byte CRC32, 0xFF
        $header = "BE" . pack('V', $crc) . "\xFF";
        return $header . $payload;
    }

    /**
     * Validate header & CRC32 and return payload.
     * @throws ProtocolException on invalid header or CRC
     */
    public static function parse(string $datagram): string
    {
        if (strlen($datagram) < 7) {
            throw new ProtocolException('Datagram too short.');
        }
        $h0 = $datagram[0] ?? '';
        $h1 = $datagram[1] ?? '';
        $crcBytes = substr($datagram, 2, 4);
        $h6 = $datagram[6] ?? '';

        if ($h0 !== 'B' || $h1 !== 'E' || $h6 !== "\xFF") {
            throw new ProtocolException('Invalid BE header.');
        }

        $payload = substr($datagram, 7);
        $crcCalc = crc32($payload);
        $crcRecv = unpack('V', $crcBytes)[1] ?? null;

        if ($crcRecv === null || $crcRecv !== $crcCalc) {
            throw new ProtocolException('CRC32 mismatch.');
        }

        return $payload;
    }
}
