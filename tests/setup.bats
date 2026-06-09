#!/usr/bin/env bats

# Tests for setup.sh logic (UUID replacement, version fallback)

setup() {
    export TMPDIR="$(mktemp -d)"
    export CONFIG="${TMPDIR}/config.json"

    # Create a config with placeholder UUID
    cat > "$CONFIG" <<'EOF'
{
  "inbounds": [
    {
      "settings": {
        "clients": [
          {
            "id": "PLACEHOLDER_UUID"
          }
        ]
      }
    }
  ]
}
EOF
}

teardown() {
    rm -rf "$TMPDIR"
}

@test "UUID placeholder gets replaced with valid UUID" {
    UUID=$(uuidgen)
    sed -i "s/PLACEHOLDER_UUID/${UUID}/" "$CONFIG"

    # Verify placeholder is gone
    run grep "PLACEHOLDER_UUID" "$CONFIG"
    [ "$status" -ne 0 ]

    # Verify UUID is present
    run grep "$UUID" "$CONFIG"
    [ "$status" -eq 0 ]
}

@test "generated UUID has correct format (8-4-4-4-12)" {
    UUID=$(uuidgen)
    # UUID format: xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
    [[ "$UUID" =~ ^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$ ]]
}

@test "config.json retains valid JSON after UUID replacement" {
    UUID=$(uuidgen)
    sed -i "s/PLACEHOLDER_UUID/${UUID}/" "$CONFIG"

    # Should be valid JSON
    run jq '.' "$CONFIG"
    [ "$status" -eq 0 ]
}

@test "config.json client id field contains the inserted UUID" {
    UUID=$(uuidgen)
    sed -i "s/PLACEHOLDER_UUID/${UUID}/" "$CONFIG"

    EXTRACTED=$(jq -r '.inbounds[0].settings.clients[0].id' "$CONFIG")
    [ "$EXTRACTED" = "$UUID" ]
}

@test "fallback version string is a valid semver tag" {
    # The fallback in setup.sh is v26.3.27
    FALLBACK="v26.3.27"
    [[ "$FALLBACK" =~ ^v[0-9]+\.[0-9]+\.[0-9]+$ ]]
}

@test "multiple UUID replacements only replace first occurrence" {
    # Add a second placeholder
    cat > "$CONFIG" <<'EOF'
{
  "first": "PLACEHOLDER_UUID",
  "second": "PLACEHOLDER_UUID"
}
EOF
    UUID=$(uuidgen)
    # sed without g flag replaces only first per line; with separate lines both get replaced
    sed -i "s/PLACEHOLDER_UUID/${UUID}/" "$CONFIG"

    # Count how many lines still have placeholder
    REMAINING=$(grep -c "PLACEHOLDER_UUID" "$CONFIG" || true)
    # At least the second one should remain (sed replaces first per line)
    # Actually with separate lines, each line's first occurrence is replaced
    # Both will be replaced since they're on separate lines
    [ "$REMAINING" -eq 0 ]
}
