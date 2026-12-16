**English** | [Português (Brasil)](README.pt-BR.md)

# SensorHub

![CI](https://github.com/wallisson12/SensorHub/actions/workflows/ci.yml/badge.svg)

IoT monitoring platform: ESP32 sensors send readings to a Laravel API, and a dashboard shows the history, device status and alerts.

> **Status:** in development (v0.1). The Docker environment is ready; the features below are being built in phases. See the [Roadmap](#roadmap).

## What it does

SensorHub receives measurements from sensors (temperature and humidity), stores the history, shows everything on a dashboard and warns you when something goes out of range.

A typical scenario: an ESP32 with a DHT22 sensor sits in a server room and posts a reading every 30 seconds. You open the dashboard to see the last hours as a chart. A rule such as "temperature above 30 °C" sends you an email when it is broken. If the device stops sending data, SensorHub marks it as offline and warns you as well.

## Features

MVP scope (checked items are done):

- [x] Dockerized development environment (PHP-FPM, Nginx, MySQL, Redis, queue worker, scheduler, Mailpit)
- [ ] User authentication
- [ ] Device management with a per-device API token
- [ ] Reading ingestion endpoint (`POST /api/v1/readings`)
- [ ] Reading history with aggregation (raw, 5 min, 1 hour, 1 day)
- [ ] Alert rules with cooldown and email notifications (queued)
- [ ] Offline device detection (scheduled)
- [ ] Dashboard with device status and charts
- [ ] Automated tests, static analysis and CI
- [ ] API documentation
- [ ] Public demo deployment

## Architecture

```
Browser / ESP32
      |  HTTP
      v
   [nginx] --FastCGI--> [app: PHP-FPM + Laravel] --> [mysql]   persistent data
                              |
                              +--> [redis]    queue and cache
                              +--> [mailpit]  dev mailbox (emails)

[queue]      same image as app: runs jobs from Redis (alert evaluation, emails)
[scheduler]  same image as app: runs scheduled tasks every minute (offline check)
```

| Service | Responsibility |
|---|---|
| `app` | Runs the Laravel application on PHP-FPM |
| `nginx` | Receives HTTP, serves static files, forwards PHP to `app` |
| `mysql` | Stores users, devices, readings and alerts |
| `redis` | Backs the job queue and the cache |
| `queue` | Worker that processes background jobs |
| `scheduler` | Triggers scheduled tasks (for example, the offline check) |
| `mailpit` | Catches emails in development |

## Tech stack

| Layer | Technology |
|---|---|
| Language / framework | PHP 8.4, Laravel |
| Database | MySQL 8 |
| Queue and cache | Redis |
| Web server | Nginx + PHP-FPM |
| Infrastructure | Docker, Docker Compose |
| Frontend (planned) | Livewire, Tailwind CSS, Chart.js |
| Quality (planned) | Pest, Larastan (PHPStan), Pint, GitHub Actions |
| Hardware (planned) | ESP32 + DHT22 sensor |

## Getting started

Requirements: Git, Docker and Docker Compose. You do not need PHP, Composer or MySQL on your machine.

```bash
git clone <repository-url> sensorhub
cd sensorhub
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose restart queue scheduler
```

Then open:

- Application: http://localhost:8080
- Mailpit (emails in development): http://localhost:8025

Useful commands:

```bash
docker compose ps                          # service status
docker compose logs -f queue               # follow the worker logs
docker compose exec app php artisan list   # Laravel commands
docker compose down                        # stop (keeps data)
docker compose down -v                     # stop and delete data
```

## Design decisions

- **Laravel**: the most widely used PHP framework, with first-class support for queues, scheduling and testing.
- **Nginx + PHP-FPM in separate containers**: each process has a single responsibility and can be scaled and updated independently.
- **Redis for queue and cache**: native Laravel support and one service for both needs. RabbitMQ would be considered if the system grew into several services.
- **HTTP instead of MQTT (MVP)**: no broker to operate and simpler deployment. MQTT is planned as an evolution.
- **Polling instead of WebSockets (MVP)**: readings arrive every 30 seconds, so a 10-second refresh is enough.
- **Hashed device tokens**: tokens are stored as SHA-256 hashes and shown only once.
- **Own Dockerfile and Compose file**: a reproducible environment that starts with one command.

## Roadmap

1. **Foundation**: Docker, code quality tools, CI
2. **Users and devices**: authentication, device CRUD, device tokens
3. **Telemetry**: ingestion endpoint, history and aggregation, reading simulator
4. **Alerts**: rules, cooldown, queued email, offline detection
5. **Dashboard**: device list, charts, alert history
6. **Quality and deployment**: API docs, health check, public demo
7. **Hardware**: ESP32 firmware, circuit diagram, demo video

Future ideas: MQTT, real-time updates with WebSockets, OTA firmware updates, remote commands, more sensor types and notification channels.

## License

To be defined.
