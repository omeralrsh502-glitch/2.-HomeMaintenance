FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

# MySQL/MariaDB connector required by this project.
RUN install-php-extensions mysqli

COPY Caddyfile /etc/caddy/Caddyfile
COPY app/ /app/public/

ENV PORT=80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
