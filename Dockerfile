
FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

# تثبيت mysqli وشهادات SSL الموثوقة
RUN install-php-extensions mysqli \
    && apk add --no-cache ca-certificates \
    && update-ca-certificates

COPY Caddyfile /etc/caddy/Caddyfile
COPY app/ /app/public/

ENV PORT=80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
