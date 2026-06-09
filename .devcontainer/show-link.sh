#!/bin/bash

# shellcheck source=common.sh
. "$(dirname "$0")/common.sh"

UUID=$(get_uuid)

if [ -z "$UUID" ]; then
    log "Error: UUID not found in config."
    exit 1
fi

SNI=$(get_sni)
LINK="vless://${UUID}@94.130.50.12:${LISTEN_PORT}?encryption=none&security=tls&sni=${SNI}&host=${SNI}&fp=chrome&allowInsecure=1&type=xhttp&mode=packet-up&path=%2F#nikvpn-codespace"

echo ""
echo "========================================"
echo "NikVPN - Your VLESS xHTTP Link"
echo "========================================"
echo "${LINK}"
echo ""
echo "Make sure port ${LISTEN_PORT} is PUBLIC (check PORTS tab)"
echo "========================================"
echo ""
