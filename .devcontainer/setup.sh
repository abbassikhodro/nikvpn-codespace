#!/bin/sh
set -e

LATEST=$(curl -sL "https://api.github.com/repos/XTLS/Xray-core/releases/latest" | grep '"tag_name"' | cut -d'"' -f4)

if [ -z "$LATEST" ]; then
    echo "[NikVPN] WARNING: GitHub API unreachable, using hardcoded fallback version."
    LATEST="v26.3.27"
fi

# Validate tag format to prevent path-traversal or injection via crafted API responses
if ! echo "$LATEST" | grep -qE '^v[0-9]+\.[0-9]+\.[0-9]+$'; then
    echo "[NikVPN] ERROR: Invalid version format: ${LATEST}"
    exit 1
fi

TMPDIR="$(mktemp -d)"

echo "[NikVPN] Downloading Xray ${LATEST}..."
curl -sL "https://github.com/XTLS/Xray-core/releases/download/${LATEST}/Xray-linux-64.zip" -o "${TMPDIR}/xray.zip"

# Verify download integrity using the official .dgst checksum file
echo "[NikVPN] Verifying download integrity..."
curl -sL "https://github.com/XTLS/Xray-core/releases/download/${LATEST}/Xray-linux-64.zip.dgst" -o "${TMPDIR}/xray.zip.dgst"
EXPECTED_SHA256=$(grep 'SHA256' "${TMPDIR}/xray.zip.dgst" | head -1 | awk -F '= ' '{print $2}' | tr -d '[:space:]')
ACTUAL_SHA256=$(sha256sum "${TMPDIR}/xray.zip" | awk '{print $1}')
if [ -z "$EXPECTED_SHA256" ] || [ "$EXPECTED_SHA256" != "$ACTUAL_SHA256" ]; then
    echo "[NikVPN] ERROR: SHA256 checksum verification failed!"
    echo "[NikVPN] Expected: ${EXPECTED_SHA256}"
    echo "[NikVPN] Got:      ${ACTUAL_SHA256}"
    rm -rf "${TMPDIR}"
    exit 1
fi
echo "[NikVPN] Checksum OK."

unzip -q "${TMPDIR}/xray.zip" -d "${TMPDIR}"
install -m 755 "${TMPDIR}/xray" /usr/local/bin/xray

echo "[NikVPN] Downloading GeoIP..."
curl -sL "https://github.com/v2fly/geoip/releases/latest/download/geoip.dat" -o /usr/local/bin/geoip.dat

echo "[NikVPN] Downloading GeoSite..."
curl -sL "https://github.com/v2fly/domain-list-community/releases/latest/download/dlc.dat" -o /usr/local/bin/geosite.dat

# UUID is now generated at runtime in start.sh to avoid baking it into Docker image layers

rm -rf "${TMPDIR}"
echo "[NikVPN] Setup complete. Xray ${LATEST} installed."
