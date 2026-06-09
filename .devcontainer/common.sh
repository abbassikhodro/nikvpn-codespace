#!/bin/bash
# Shared constants and helper functions for NikVPN Codespace scripts.

# ── Paths ──────────────────────────────────────────────────────────────
XRAY_BIN="/usr/local/bin/xray"
XRAY_CONFIG="/etc/xray/config.json"
XRAY_LOG="/tmp/xray.log"
XRAY_ERROR_LOG="/tmp/xray-error.log"
GEOIP_DAT="/usr/local/bin/geoip.dat"
GEOSITE_DAT="/usr/local/bin/geosite.dat"

# ── Network ────────────────────────────────────────────────────────────
LISTEN_PORT=443

# ── Naming ─────────────────────────────────────────────────────────────
PROJECT_NAME="NikVPN"
LOG_PREFIX="[${PROJECT_NAME}]"
TMUX_SESSION="nikvpn"

# ── URLs ───────────────────────────────────────────────────────────────
XRAY_RELEASES_API="https://api.github.com/repos/XTLS/Xray-core/releases/latest"
XRAY_DOWNLOAD_BASE="https://github.com/XTLS/Xray-core/releases/download"
GEOIP_URL="https://github.com/v2fly/geoip/releases/latest/download/geoip.dat"
GEOSITE_URL="https://github.com/v2fly/domain-list-community/releases/latest/download/dlc.dat"
KEEPALIVE_URL="https://github.com/"
KEEPALIVE_INTERVAL=180

# ── Fallback Xray version (if API is unreachable) ─────────────────────
XRAY_FALLBACK_VERSION="v26.3.27"

# ── Helper functions ───────────────────────────────────────────────────

# Print a prefixed log message.
#   log "message"
log() {
    echo "${LOG_PREFIX} $1"
}

# Download a file silently, following redirects.
#   download <url> <dest>
download() {
    local url="$1" dest="$2"
    curl -sL "$url" -o "$dest"
}

# Read the UUID from the Xray config file.
#   get_uuid  →  prints UUID to stdout
get_uuid() {
    grep -o '"id": *"[^"]*"' "$XRAY_CONFIG" \
        | head -1 \
        | grep -o '"[^"]*"$' \
        | tr -d '"'
}

# Build the SNI hostname for this Codespace.
#   get_sni  →  prints SNI to stdout
get_sni() {
    echo "${CODESPACE_NAME}-${LISTEN_PORT}.app.github.dev"
}
