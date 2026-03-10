FROM debian:bullseye-slim

RUN apt-get update && apt-get install -y --no-install-recommends \
    vsftpd \
    && rm -rf /var/lib/apt/lists/*

RUN mkdir -p /var/ftp/pub /var/ftp/upload /var/run/vsftpd/empty \
    && chmod 755 /var/ftp/pub \
    && chmod 777 /var/ftp/upload

RUN echo "Welcome to CyberGyudon FTP Server" > /var/ftp/pub/welcome.txt && \
    echo "Internal documents - DO NOT SHARE" > /var/ftp/pub/readme.txt && \
    echo "admin:admin123" > /var/ftp/pub/.credentials_backup.txt

COPY vsftpd.conf /etc/vsftpd.conf

EXPOSE 21 21100-21110

CMD ["vsftpd", "/etc/vsftpd.conf"]
