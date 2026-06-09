#!/bin/sh
set -e

LATEST=$(curl -sL "https://api.github.com/repos/XTLS/Xray-core/releases/latest" | grep '"tag_name"' | cut -d'"' -f4)

if [ -z "$LATEST" ]; then
    echo "[NikVPN] Warning: Could not fetch latest Xray version, using fallback."
    LATEST="v26.3.27"
fi

TMPDIR="$(mktemp -d)"
trap 'rm -rf "${TMPDIR}"' EXIT

echo "[NikVPN] Downloading Xray ${LATEST}..."
if ! curl -fSL "https://github.com/XTLS/Xray-core/releases/download/${LATEST}/Xray-linux-64.zip" -o "${TMPDIR}/xray.zip"; then
    echo "[NikVPN] Error: Failed to download Xray ${LATEST}." >&2
    exit 1
fi

if ! unzip -q "${TMPDIR}/xray.zip" -d "${TMPDIR}"; then
    echo "[NikVPN] Error: Failed to extract Xray archive." >&2
    exit 1
fi

if [ ! -f "${TMPDIR}/xray" ]; then
    echo "[NikVPN] Error: Xray binary not found after extraction." >&2
    exit 1
fi

install -m 755 "${TMPDIR}/xray" /usr/local/bin/xray

echo "[NikVPN] Downloading GeoIP..."
if ! curl -fSL "https://github.com/v2fly/geoip/releases/latest/download/geoip.dat" -o /usr/local/bin/geoip.dat; then
    echo "[NikVPN] Error: Failed to download GeoIP database." >&2
    exit 1
fi

echo "[NikVPN] Downloading GeoSite..."
if ! curl -fSL "https://github.com/v2fly/domain-list-community/releases/latest/download/dlc.dat" -o /usr/local/bin/geosite.dat; then
    echo "[NikVPN] Error: Failed to download GeoSite database." >&2
    exit 1
fi

UUID=$(uuidgen)
if [ -z "$UUID" ]; then
    echo "[NikVPN] Error: Failed to generate UUID." >&2
    exit 1
fi

if ! grep -q "PLACEHOLDER_UUID" /etc/xray/config.json; then
    echo "[NikVPN] Error: PLACEHOLDER_UUID not found in config.json — config may already be initialized." >&2
    exit 1
fi

sed -i "s/PLACEHOLDER_UUID/${UUID}/" /etc/xray/config.json

echo "[NikVPN] Setup complete. Xray ${LATEST} installed with UUID: ${UUID}"
