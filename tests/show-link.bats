#!/usr/bin/env bats

# Tests for show-link.sh

setup() {
    export TMPDIR="$(mktemp -d)"
    export CONFIG="${TMPDIR}/config.json"
    export CODESPACE_NAME="test-codespace-abc123"

    # Create a valid config with a known UUID
    cat > "$CONFIG" <<'EOF'
{
  "inbounds": [
    {
      "settings": {
        "clients": [
          {
            "id": "550e8400-e29b-41d4-a716-446655440000"
          }
        ]
      }
    }
  ]
}
EOF

    # Create a testable version of show-link.sh that uses our config path
    export SHOW_LINK="${TMPDIR}/show-link.sh"
    sed "s|CONFIG=\"/etc/xray/config.json\"|CONFIG=\"${CONFIG}\"|" \
        "${BATS_TEST_DIRNAME}/../.devcontainer/show-link.sh" > "$SHOW_LINK"
    chmod +x "$SHOW_LINK"
}

teardown() {
    rm -rf "$TMPDIR"
}

@test "show-link.sh extracts UUID from config" {
    run bash "$SHOW_LINK"
    [ "$status" -eq 0 ]
    [[ "$output" == *"550e8400-e29b-41d4-a716-446655440000"* ]]
}

@test "show-link.sh generates valid VLESS link format" {
    run bash "$SHOW_LINK"
    [ "$status" -eq 0 ]
    [[ "$output" == *"vless://550e8400-e29b-41d4-a716-446655440000@"* ]]
}

@test "show-link.sh includes correct SNI from CODESPACE_NAME" {
    run bash "$SHOW_LINK"
    [ "$status" -eq 0 ]
    [[ "$output" == *"test-codespace-abc123-443.app.github.dev"* ]]
}

@test "show-link.sh includes xhttp transport type" {
    run bash "$SHOW_LINK"
    [ "$status" -eq 0 ]
    [[ "$output" == *"type=xhttp"* ]]
}

@test "show-link.sh includes packet-up mode" {
    run bash "$SHOW_LINK"
    [ "$status" -eq 0 ]
    [[ "$output" == *"mode=packet-up"* ]]
}

@test "show-link.sh fails when UUID is missing from config" {
    # Overwrite config with no UUID
    cat > "$CONFIG" <<'EOF'
{
  "inbounds": [
    {
      "settings": {
        "clients": []
      }
    }
  ]
}
EOF
    run bash "$SHOW_LINK"
    [ "$status" -eq 1 ]
    [[ "$output" == *"Error"* ]]
}

@test "show-link.sh fails when config file does not exist" {
    rm -f "$CONFIG"
    run bash "$SHOW_LINK"
    [ "$status" -ne 0 ]
}

@test "show-link.sh displays port reminder" {
    run bash "$SHOW_LINK"
    [ "$status" -eq 0 ]
    [[ "$output" == *"port 443"* ]]
}
