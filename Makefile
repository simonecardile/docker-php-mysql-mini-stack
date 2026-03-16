SHELL := /bin/bash

.PHONY: help bootstrap build up down restart reset-db logs logs-php logs-nginx logs-mysql logs-mailpit ps shell-php shell-mysql composer-install db-users db-coupons db-orders

help:
	@echo "Available commands:"
	@echo "  make bootstrap        - first project setup"
	@echo "  make build            - build containers"
	@echo "  make up               - start the stack"
	@echo "  make down             - stop and remove containers"
	@echo "  make restart          - restart services"
	@echo "  make reset-db         - rebuild stack and reset database volume"
	@echo "  make logs             - show all logs"
	@echo "  make logs-php         - show php logs"
	@echo "  make logs-nginx       - show nginx logs"
	@echo "  make logs-mysql       - show mysql logs"
	@echo "  make logs-mailpit     - show mailpit logs"
	@echo "  make ps               - show compose service status"
	@echo "  make shell-php        - open a shell in php container"
	@echo "  make shell-mysql      - open a shell in mysql container"
	@echo "  make composer-install - install PHP dependencies"
	@echo "  make db-users         - query users table"
	@echo "  make db-coupons       - query coupons with users"
	@echo "  make db-orders        - query orders with users and coupons"

bootstrap:
	./scripts/bootstrap.sh

build:
	docker compose build

up:
	docker compose up -d

down:
	docker compose down

restart:
	docker compose restart

reset-db:
	./scripts/reset-db.sh

logs:
	docker compose logs --tail=200

logs-php:
	docker compose logs --tail=200 php

logs-nginx:
	docker compose logs --tail=200 nginx

logs-mysql:
	docker compose logs --tail=200 mysql

logs-mailpit:
	docker compose logs --tail=200 mailpit

ps:
	docker compose ps

shell-php:
	docker compose exec php sh

shell-mysql:
	docker compose exec mysql sh

composer-install:
	docker compose run --rm php composer install

db-users:
	docker compose exec mysql mysql -uapp -papp mini_stack -e "SELECT id, first_name, last_name, email FROM users ORDER BY id DESC;"

db-coupons:
	docker compose exec mysql mysql -uapp -papp mini_stack -e "SELECT coupons.id, coupons.code, coupons.amount, coupons.status, users.first_name, users.last_name FROM coupons INNER JOIN users ON users.id = coupons.user_id ORDER BY coupons.id DESC;"

db-orders:
	docker compose exec mysql mysql -uapp -papp mini_stack -e "SELECT orders.id, orders.order_number, orders.total, orders.status, users.first_name, users.last_name, coupons.code AS coupon_code FROM orders INNER JOIN users ON users.id = orders.user_id LEFT JOIN coupons ON coupons.id = orders.coupon_id ORDER BY orders.id DESC;"
