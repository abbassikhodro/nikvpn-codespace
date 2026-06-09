FROM debian:bookworm-slim

ARG XRAY_CONFIG=/etc/xray/config.json
ARG XRAY_BIN_DIR=/usr/local/bin

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
       bash curl unzip ca-certificates uuid-runtime tmux jq \
    && rm -rf /var/lib/apt/lists/* \
    && mkdir -p "$(dirname ${XRAY_CONFIG})"

COPY config.json ${XRAY_CONFIG}
COPY common.sh /tmp/common.sh
COPY setup.sh /tmp/setup.sh

RUN chmod +x /tmp/common.sh /tmp/setup.sh \
    && /tmp/setup.sh \
    && rm /tmp/setup.sh

COPY common.sh ${XRAY_BIN_DIR}/common.sh
COPY show-link.sh ${XRAY_BIN_DIR}/show-link.sh
COPY start.sh ${XRAY_BIN_DIR}/start.sh

RUN chmod +x ${XRAY_BIN_DIR}/common.sh \
    && chmod +x ${XRAY_BIN_DIR}/show-link.sh \
    && chmod +x ${XRAY_BIN_DIR}/start.sh

EXPOSE 443

CMD ["/usr/local/bin/xray", "run", "-c", "/etc/xray/config.json"]
