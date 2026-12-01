FROM php:8.5.12-fpm-alpine
WORKDIR /workspace
RUN php -r 'exit(extension_loaded("mbstring") ? 0 : 1);'
COPY tools/planning /tool
ENTRYPOINT ["php", "/tool/validate.php"]
