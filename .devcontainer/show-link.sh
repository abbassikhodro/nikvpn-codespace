#!/bin/bash
CONFIG="/etc/xray/config.json"
UUID=$(sudo grep -o '"id": *"[^"]*"' "$CONFIG" | head -1 | grep -o '"[^"]*"$' | tr -d '"')

if [ -z "$UUID" ]; then
    echo "[NikVPN] Error: UUID not found in config."
    exit 1
fi

SNI="${CODESPACE_NAME}-443.app.github.dev"
# NOTE: allowInsecure=1 is required because the client connects via a clean IP
# that does not match the Codespace TLS certificate's SAN.  This disables
# certificate verification on the client side, which means the connection is
# susceptible to MITM attacks between the client and the clean-IP endpoint.
LINK="vless://${UUID}@94.130.50.12:443?encryption=none&security=tls&sni=${SNI}&host=${SNI}&fp=chrome&allowInsecure=1&type=xhttp&mode=packet-up&path=%2F#nikvpn-codespace"

echo ""
echo "========================================"
echo "🔗 NikVPN - Your VLESS xHTTP Link"
echo "========================================"
echo "${LINK}"
echo ""
echo "📌 Make sure port 443 is PUBLIC (check PORTS tab)"
echo "⚠️  allowInsecure=1 is set — TLS cert is not verified by the client."
echo "========================================"
echo ""
