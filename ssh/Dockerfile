FROM debian:bullseye-slim

ARG SSH_USER_ADMIN=admin
ARG SSH_PASS_ADMIN=admin
ARG SSH_PASS_ROOT=toor

RUN apt-get update && apt-get install -y --no-install-recommends \
    openssh-server \
    rsyslog \
    && rm -rf /var/lib/apt/lists/*

RUN mkdir -p /var/run/sshd /var/log

RUN echo "root:${SSH_PASS_ROOT}" | chpasswd

RUN useradd -m -s /bin/bash ${SSH_USER_ADMIN} \
    && echo "${SSH_USER_ADMIN}:${SSH_PASS_ADMIN}" | chpasswd

RUN mkdir -p /home/${SSH_USER_ADMIN}/documents \
    && echo "Database backup credentials:" > /home/${SSH_USER_ADMIN}/documents/notes.txt \
    && echo "  Host: db" >> /home/${SSH_USER_ADMIN}/documents/notes.txt \
    && echo "  User: root" >> /home/${SSH_USER_ADMIN}/documents/notes.txt \
    && echo "  Pass: password123" >> /home/${SSH_USER_ADMIN}/documents/notes.txt \
    && echo "" >> /home/${SSH_USER_ADMIN}/documents/notes.txt \
    && echo "FTP server: ftp://anonymous@ftp" >> /home/${SSH_USER_ADMIN}/documents/notes.txt \
    && chown -R ${SSH_USER_ADMIN}:${SSH_USER_ADMIN} /home/${SSH_USER_ADMIN}

RUN sed -i 's/#PermitRootLogin prohibit-password/PermitRootLogin yes/' /etc/ssh/sshd_config \
    && sed -i 's/#PasswordAuthentication yes/PasswordAuthentication yes/' /etc/ssh/sshd_config \
    && sed -i 's/#LogLevel INFO/LogLevel VERBOSE/' /etc/ssh/sshd_config \
    && echo "SyslogFacility AUTH" >> /etc/ssh/sshd_config

RUN ssh-keygen -A

COPY start-ssh.sh /start-ssh.sh
RUN chmod +x /start-ssh.sh

EXPOSE 22

CMD ["/start-ssh.sh"]
