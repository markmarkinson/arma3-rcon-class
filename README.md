# arma-rcon-modern

> Moderner, getesteter **BattlEye RCON**‑Client für **PHP 8.2+** (Arma 2/3, DayZ). Implementiert das **BERCon v2**‑Protokoll inkl. CRC32‑Header, Sequenznummern, Multipart‑Antworten und Keep‑Alive.

[![CI](https://img.shields.io/github/actions/workflow/status/USER/REPO/ci.yml?branch=main)](https://github.com/USER/REPO/actions)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777bb4)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## Warum?
Das ursprüngliche Repo ([felixms/arma-rcon-class-php](https://github.com/felixms/arma-rcon-class-php)) verwendet ältere PHP‑Versionen und eine monolithische Datei. Diese Bibliothek ist **neu geschrieben**, PSR‑4‑strukturiert und folgt den offiziellen **BattlEye‑Spezifikationen** (Header `BE + CRC32 + 0xFF`, Login/Command/Message‑Pakete, Keep‑Alive ≤45 s).

**Referenzen:** BattlEye BERCon‑Spezifikation, Bohemia/BattlEye‑Doku, RCON‑Port/UDP‑Hinweise der Provider.

---

## Installation

```bash
composer require markmarkinson/arma-rcon-modern
```

*(Bis zur Veröffentlichung: Repo klonen und `composer install` ausführen.)*

---

## Quick Start

```php
<?php
declare(strict_types=1);

use ArmaRcon\RconClient;

$client = new RconClient(
    host: '127.0.0.1',
    port: 2302,            // RCON-Port (BattlEye), meist Gameport+3
    timeoutSec: 2
);

$client->connect('yourRconPassword'); // Login durchführen

// Einen Befehl senden
$response = $client->command('players');
echo $response . PHP_EOL;

// Komfortmethoden
$client->sayGlobal('Server wird in 5 Min. neu gestartet');
$client->kickPlayer(17, 'Rule violation');

$client->disconnect();
```

### Events / Server-Messages
Du kannst eingehende **Server-Messages** (Packet‑Typ 0x02) lesen und automatisch quittieren:
```php
$client->loop(function(string $message): void {
    echo "[SERVER] $message
";
}, loops: 1000);
```

---

## Features

- ✅ **Komplettes BERCon v2**: Login, Command, Server‑Message ACK  
- 🧩 **Multipart‑Antworten** werden automatisch zusammengesetzt  
- 🔁 **Keep‑Alive** (leeres Command‑Paket) – Intervall konfigurierbar  
- ⚙️ **UDP‑Transport** via PHP‑Streams (keine ext‑sockets Pflicht)  
- 🧪 **PHPUnit‑Tests** (Packet‑Encoder, Multipart‑Reassembly)  
- 🧰 **PSR‑4**, PHPStan, GitHub Actions

---

## Best Practices

- **UDP**: Stelle sicher, dass der **RCON‑Port (UDP)** offen ist (oft **Gameport+3**).  
- Sende **regelmäßig Keep‑Alive ≤45 s**, wenn du keine Kommandos sendest.  
- Netzwerk‑Timeouts konservativ einstellen (1‑3 s), bei Bedarf wiederholen.  
- Antworten können **fragmentiert** sein – die Lib setzt sie automatisch zusammen.

---

## API (Auszug)

```php
// Verbindung
public function connect(string $password): void;
public function disconnect(): void;
public function reconnect(): void;

// Senden
public function command(string $command, ?int $timeoutSec=null): string;
public function sayGlobal(string $message): void;
public function sayPlayer(int $playerId, string $message): void;
public function kickPlayer(int $playerId, string $reason='Admin Kick'): void;

// Loop & KeepAlive
public function loop(?callable $onServerMessage, int $loops=-1, int $keepAliveSeconds=40): void;
public function sendKeepAlive(): void;
```

---

## Beispiele
Siehe `examples/` für Minimalbeispiele (CLI).

---

## Entwicklung

```bash
composer install
composer test
composer stan
```

---

## Lizenz & Credits

- **MIT** (siehe LICENSE)  
- Inspiriert von **felixms/arma-rcon-class-php** (MIT). Diese Implementierung ist **neu** und hält sich an die BattlEye‑Spezifikation.
