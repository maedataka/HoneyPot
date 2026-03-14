FROM debian:bullseye-slim

ENV APACHE_VERSION=2.4.49
ENV HTTPD_PREFIX=/usr/local/apache2

RUN apt-get update && apt-get install -y --no-install-recommends \
    build-essential \
    wget \
    ca-certificates \
    libapr1-dev \
    libaprutil1-dev \
    libpcre3-dev \
    libssl-dev \
    libnghttp2-dev \
    php-fpm \
    php-mysqli \
    php-gd \
    php-xml \
    php-mbstring \
    openssl \
    && rm -rf /var/lib/apt/lists/*

RUN wget -q "https://archive.apache.org/dist/httpd/httpd-${APACHE_VERSION}.tar.gz" \
    && tar xzf httpd-${APACHE_VERSION}.tar.gz \
    && cd httpd-${APACHE_VERSION} \
    && ./configure \
        --prefix=${HTTPD_PREFIX} \
        --enable-mods-shared=all \
         --enable-mpms-shared=all \
         --with-mpm=event \
        --enable-ssl \
        --enable-cgi \
        --enable-cgid \
        --enable-rewrite \
        --enable-proxy \
        --with-ssl \
        --with-nghttp2 \
    && make -j$(nproc) \
    && make install \
    && cd / \
    && rm -rf httpd-${APACHE_VERSION} httpd-${APACHE_VERSION}.tar.gz

RUN mkdir -p /var/www/html \
    && mkdir -p /var/log/apache2 \
    && mkdir -p /run/php \
    && mkdir -p ${HTTPD_PREFIX}/conf/extra

RUN openssl req -x509 -nodes -days 3650 \
    -subj "/C=JP/ST=Tokyo/L=Tokyo/O=Honeypot/CN=localhost" \
    -newkey rsa:2048 \
    -keyout ${HTTPD_PREFIX}/conf/server.key \
    -out ${HTTPD_PREFIX}/conf/server.crt

COPY httpd.conf ${HTTPD_PREFIX}/conf/httpd.conf
COPY start.sh /start.sh
RUN chmod +x /start.sh

RUN mkdir -p /var/www/html/upload/uploads \
    && chmod 777 /var/www/html/upload/uploads

RUN chmod u+s /usr/bin/find

EXPOSE 80 443 8080

CMD ["/start.sh"]
