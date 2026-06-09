#!/bin/sh
set -e

# shellcheck source=common.sh
. "$(dirname "$0")/common.sh"

LATEST=$(curl -sL "$XRAY_RELEASES_API" | grep '"tag_name"' | cut -d'"' -f4)

if [ -z "$LATEST" ]; then
    LATEST="$XRAY_FALLBACK_VERSION"
fi

TMPDIR="$(mktemp -d)"

log "Downloading Xray ${LATEST}..."
download "${XRAY_DOWNLOAD_BASE}/${LATEST}/Xray-linux-64.zip" "${TMPDIR}/xray.zip"
unzip -q "${TMPDIR}/xray.zip" -d "${TMPDIR}"
install -m 755 "${TMPDIR}/xray" "$XRAY_BIN"

log "Downloading GeoIP..."
download "$GEOIP_URL" "$GEOIP_DAT"

log "Downloading GeoSite..."
download "$GEOSITE_URL" "$GEOSITE_DAT"

UUID=$(uuidgen)
sed -i "s/PLACEHOLDER_UUID/${UUID}/" "$XRAY_CONFIG"

rm -rf "${TMPDIR}"
log "Setup complete. Xray ${LATEST} installed with UUID: ${UUID}"
