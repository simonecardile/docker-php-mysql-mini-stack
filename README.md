# docker-php-mysql-mini-stack

A public learning repository to practice Docker with a PHP, Nginx, MySQL, Adminer, and Mailpit stack.

## Current goal

Bootstrap a local multi-service development environment with:

- nginx
- php-fpm
- mysql
- adminer
- mailpit

## First step outcome

At this stage, the repository provides:

- a custom PHP-FPM image
- an Nginx service connected to PHP-FPM
- a MySQL service with persistent storage
- Adminer for DB inspection
- Mailpit for local mail testing
- a first PHP page that reads environment variables and tests DB connectivity
