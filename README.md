# docker-php-mysql-mini-stack

A public learning repository to practice Docker with a realistic local PHP stack based on:

- Nginx
- PHP-FPM
- MySQL
- Adminer
- Mailpit

## Goal

This project was built to learn how a real multi-service local development environment works with Docker Compose.

It demonstrates:

- custom PHP image build
- reverse proxy + PHP-FPM integration
- MySQL with persistent volume
- database bootstrap through SQL init scripts
- Adminer for DB inspection
- Mailpit for local SMTP testing
- environment-based configuration
- CRUD flows with related entities
- service-to-service communication inside Docker
- basic operational workflows for development

## Stack

- Docker Desktop
- WSL 2
- Docker Compose
- Nginx
- PHP 8.3 FPM
- MySQL 8
- Adminer
- Mailpit
- PHPMailer

## Application Overview

The mini app includes three entities:

- users
- coupons
- orders

Relationships:

- a coupon belongs to a user
- an order belongs to a user
- an order may optionally use a coupon

When a new order is created, a confirmation email is sent to Mailpit.

## Repository Structure

```text
docker-php-mysql-mini-stack/
├─ app/
│  ├─ public/
│  │  ├─ index.php
│  │  ├─ users.php
│  │  ├─ user-edit.php
│  │  ├─ user-delete.php
│  │  ├─ coupons.php
│  │  └─ orders.php
│  ├─ src/
│  │  ├─ db.php
│  │  ├─ helpers.php
│  │  ├─ user_repository.php
│  │  ├─ coupon_repository.php
│  │  ├─ order_repository.php
│  │  └─ mailer.php
│  ├─ composer.json
│  └─ composer.lock
├─ docker/
│  ├─ mysql/
│  │  └─ init/
│  │     └─ 001_schema.sql
│  ├─ nginx/
│  │  └─ default.conf
│  └─ php/
│     └─ Dockerfile
├─ scripts/
│  ├─ bootstrap.sh
│  └─ reset-db.sh
├─ .dockerignore
├─ .env.example
├─ .gitignore
├─ compose.yaml
├─ Makefile
└─ README.md
```

## Services

### nginx
Serves the public PHP application and forwards PHP requests to the `php` container through FastCGI.

### php
Runs PHP-FPM and the application code. Also used for Composer and application-level commands.

### mysql
Stores all application data in a persistent named volume and executes SQL bootstrap scripts on first initialization.

### adminer
Provides a browser-based MySQL administration interface.

### mailpit
Provides a local SMTP server and a web UI to inspect sent emails.

## Exposed URLs

- App: `http://localhost:8080`
- Adminer: `http://localhost:8081`
- Mailpit UI: `http://localhost:8025`

## Local Setup

### 1. Create the local environment file

```bash
cp .env.example .env
```

### 2. Bootstrap the whole project

```bash
make bootstrap
```

Or manually:

```bash
docker compose build
docker compose run --rm php composer install
docker compose up -d
```

## Common Commands

### Start the stack
```bash
make up
```

### Stop and remove containers
```bash
make down
```

### Restart services
```bash
make restart
```

### Reset the database volume
```bash
make reset-db
```

### Show service status
```bash
make ps
```

### Show logs
```bash
make logs
make logs-php
make logs-nginx
make logs-mysql
make logs-mailpit
```

### Open a shell in containers
```bash
make shell-php
make shell-mysql
```

### Install PHP dependencies
```bash
make composer-install
```

## Database Queries

### Users
```bash
make db-users
```

### Coupons
```bash
make db-coupons
```

### Orders
```bash
make db-orders
```

## Mail Testing

When a new order is created from `/orders.php`, the application sends a confirmation email through Mailpit.

You can inspect the message at:

```text
http://localhost:8025
```

## Important Notes

### Database initialization
MySQL init scripts inside `/docker-entrypoint-initdb.d` are executed only when the MySQL data volume is initialized for the first time.

If you change the SQL bootstrap file and want to re-run initialization, use:

```bash
make reset-db
```

### Runtime vs build
- source code is mounted through bind mounts
- MySQL data is stored in a named volume
- build context is limited through `.dockerignore`

## What I learned in this repository

- how to build and run a multi-service Docker stack
- how Nginx and PHP-FPM work together
- how to use MySQL with a persistent volume
- how to bootstrap a database through Docker init scripts
- how bind mounts differ from named volumes
- how services communicate inside Docker networks
- how to structure a small PHP app with repositories and helpers
- how to work with related entities in MySQL
- how to send emails to a local SMTP service with Mailpit
- how to use operational commands for build, start, stop, reset, logs, and debugging

## Disclaimer

This repository is intentionally educational and lightweight.
The goal is to learn operational and architectural fundamentals, not to provide a production-ready application.
