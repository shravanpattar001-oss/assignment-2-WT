FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

COPY Caddyfile /etc/caddy/Caddyfile
COPY index.php process.php style.css script.js ./

ENV PORT=80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
