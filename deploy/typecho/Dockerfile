FROM docker.io/library/php:8.2-apache-bookworm@sha256:23e65d37823cc12386bdd1aec778c3a6a80aee381ca0f8c6376c5b2fc6c79f13

RUN set -eux; \
    a2enmod rewrite headers expires; \
    sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf

COPY typecho/ /opt/typecho/
COPY docker-entrypoint-cozyweb /usr/local/bin/docker-entrypoint-cozyweb
COPY php-cozyweb.ini /usr/local/etc/php/conf.d/zz-cozyweb.ini

RUN set -eux; \
    chmod 0755 /usr/local/bin/docker-entrypoint-cozyweb; \
    chown -R root:root /opt/typecho; \
    find /opt/typecho -type d -exec chmod 0755 {} +; \
    find /opt/typecho -type f -exec chmod 0644 {} +

WORKDIR /var/www/html
ENTRYPOINT ["/usr/local/bin/docker-entrypoint-cozyweb"]
CMD ["apache2-foreground"]

HEALTHCHECK --interval=15s --timeout=3s --start-period=30s --retries=5 \
  CMD php -r '$s=@fsockopen("127.0.0.1",80); exit($s ? 0 : 1);'

