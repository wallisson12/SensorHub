[English](README.md) | **Português (Brasil)**

# SensorHub

![CI](https://github.com/wallisson12/SensorHub/actions/workflows/ci.yml/badge.svg)

Plataforma de monitoramento IoT: sensores ESP32 enviam leituras para uma API Laravel, e um dashboard mostra o histórico, o status dos dispositivos e os alertas.

> **Status:** em desenvolvimento (v0.1). O ambiente Docker está pronto; as funcionalidades abaixo estão sendo construídas em fases. Veja o [Roadmap](#roadmap).

## O que ele faz

O SensorHub recebe medições de sensores (temperatura e umidade), guarda o histórico, mostra tudo em um dashboard e avisa quando algo sai do normal.

Um cenário típico: um ESP32 com sensor DHT22 fica em uma sala de servidores e envia uma leitura a cada 30 segundos. Você abre o dashboard e vê as últimas horas em um gráfico. Uma regra como "temperatura acima de 30 °C" envia um e-mail quando é violada. Se o dispositivo parar de enviar dados, o SensorHub o marca como offline e também avisa.

## Funcionalidades

Escopo do MVP (itens marcados estão prontos):

- [x] Ambiente de desenvolvimento com Docker (PHP-FPM, Nginx, MySQL, Redis, worker de fila, scheduler, Mailpit)
- [X] Autenticação de usuários
- [ ] Gestão de dispositivos com token de API por dispositivo
- [ ] Endpoint de recebimento de leituras (`POST /api/v1/readings`)
- [ ] Histórico de leituras com agregação (bruto, 5 min, 1 hora, 1 dia)
- [ ] Regras de alerta com cooldown e notificação por e-mail (em fila)
- [ ] Detecção de dispositivo offline (agendada)
- [ ] Dashboard com status dos dispositivos e gráficos
- [ ] Testes automatizados, análise estática e CI
- [ ] Documentação da API
- [ ] Deploy público de demonstração

## Arquitetura

```
Navegador / ESP32
      |  HTTP
      v
   [nginx] --FastCGI--> [app: PHP-FPM + Laravel] --> [mysql]   dados permanentes
                              |
                              +--> [redis]    fila e cache
                              +--> [mailpit]  caixa de e-mail de desenvolvimento

[queue]      mesma imagem do app: executa jobs do Redis (avaliação de alertas, e-mails)
[scheduler]  mesma imagem do app: executa tarefas agendadas a cada minuto (checagem de offline)
```

| Serviço | Responsabilidade |
|---|---|
| `app` | Executa a aplicação Laravel no PHP-FPM |
| `nginx` | Recebe o HTTP, serve arquivos estáticos e repassa o PHP ao `app` |
| `mysql` | Guarda usuários, dispositivos, leituras e alertas |
| `redis` | Sustenta a fila de jobs e o cache |
| `queue` | Worker que processa os jobs em segundo plano |
| `scheduler` | Dispara tarefas agendadas (por exemplo, a checagem de offline) |
| `mailpit` | Captura e-mails em desenvolvimento |

## Stack

| Camada | Tecnologia |
|---|---|
| Linguagem / framework | PHP 8.4, Laravel |
| Banco de dados | MySQL 8 |
| Fila e cache | Redis |
| Servidor web | Nginx + PHP-FPM |
| Infraestrutura | Docker, Docker Compose |
| Frontend (planejado) | Livewire, Tailwind CSS, Chart.js |
| Qualidade (planejado) | Pest, Larastan (PHPStan), Pint, GitHub Actions |
| Hardware (planejado) | ESP32 + sensor DHT22 |

## Como rodar

Requisitos: Git, Docker e Docker Compose. Não é preciso ter PHP, Composer nem MySQL instalados na sua máquina.

```bash
git clone <url-do-repositorio> sensorhub
cd sensorhub
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose restart queue scheduler
```

Depois abra:

- Aplicação: http://localhost:8080
- Mailpit (e-mails em desenvolvimento): http://localhost:8025

Comandos úteis:

```bash
docker compose ps                          # estado dos serviços
docker compose logs -f queue               # acompanhar os logs do worker
docker compose exec app php artisan list   # comandos do Laravel
docker compose down                        # parar (mantém os dados)
docker compose down -v                     # parar e apagar os dados
```

## Decisões de projeto

- **Laravel**: o framework PHP mais usado, com suporte de primeira classe a filas, agendamento e testes.
- **Nginx + PHP-FPM em containers separados**: cada processo tem uma única responsabilidade e pode escalar e ser atualizado de forma independente.
- **Redis para fila e cache**: suporte nativo do Laravel e um único serviço para as duas necessidades. O RabbitMQ seria considerado se o sistema virasse vários serviços.
- **HTTP em vez de MQTT (MVP)**: sem broker para operar e deploy mais simples. O MQTT está planejado como evolução.
- **Polling em vez de WebSockets (MVP)**: as leituras chegam a cada 30 segundos, então atualizar a cada 10 segundos é suficiente.
- **Tokens de dispositivo com hash**: os tokens são guardados como hash SHA-256 e exibidos uma única vez.
- **Dockerfile e Compose próprios**: ambiente reproduzível que sobe com um comando.

## Roadmap

1. **Fundação**: Docker, ferramentas de qualidade de código, CI
2. **Usuários e dispositivos**: autenticação, CRUD de dispositivos, tokens
3. **Telemetria**: endpoint de recebimento, histórico e agregação, simulador de leituras
4. **Alertas**: regras, cooldown, e-mail em fila, detecção de offline
5. **Dashboard**: lista de dispositivos, gráficos, histórico de alertas
6. **Qualidade e deploy**: documentação da API, health check, demo pública
7. **Hardware**: firmware do ESP32, diagrama do circuito, vídeo de demonstração

Ideias futuras: MQTT, atualização em tempo real com WebSockets, atualização de firmware OTA, comandos remotos, mais tipos de sensor e canais de notificação.

## Licença

A definir.
