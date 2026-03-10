FROM debian:bullseye-slim

RUN apt-get update && \
    DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends \
    postfix \
    rsyslog \
    && rm -rf /var/lib/apt/lists/*

RUN postconf -e "myhostname = mail.cybergyudon.local" \
    && postconf -e "mydomain = cybergyudon.local" \
    && postconf -e "myorigin = \$mydomain" \
    && postconf -e "inet_interfaces = all" \
    && postconf -e "inet_protocols = ipv4" \
    && postconf -e "mydestination = \$myhostname, localhost.\$mydomain, localhost, \$mydomain" \
    && postconf -e "mynetworks = 0.0.0.0/0" \
    && postconf -e "smtpd_relay_restrictions = permit" \
    && postconf -e "smtpd_recipient_restrictions = permit" \
    && postconf -e "smtpd_banner = CyberGyudon ESMTP Mail Server"

COPY start-smtp.sh /start-smtp.sh
RUN chmod +x /start-smtp.sh

EXPOSE 25

CMD ["/start-smtp.sh"]
