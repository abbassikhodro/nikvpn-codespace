#!/usr/bin/env bats

# Tests for config.json validity and structure

setup() {
    export CONFIG="${BATS_TEST_DIRNAME}/../.devcontainer/config.json"
}

@test "config.json is valid JSON" {
    run jq '.' "$CONFIG"
    [ "$status" -eq 0 ]
}

@test "config.json has inbounds section" {
    run jq '.inbounds' "$CONFIG"
    [ "$status" -eq 0 ]
    [ "$output" != "null" ]
}

@test "config.json has outbounds section" {
    run jq '.outbounds' "$CONFIG"
    [ "$status" -eq 0 ]
    [ "$output" != "null" ]
}

@test "config.json has routing section" {
    run jq '.routing' "$CONFIG"
    [ "$status" -eq 0 ]
    [ "$output" != "null" ]
}

@test "config.json inbound listens on port 443" {
    PORT=$(jq '.inbounds[0].port' "$CONFIG")
    [ "$PORT" -eq 443 ]
}

@test "config.json inbound uses vless protocol" {
    PROTO=$(jq -r '.inbounds[0].protocol' "$CONFIG")
    [ "$PROTO" = "vless" ]
}

@test "config.json inbound uses xhttp network" {
    NET=$(jq -r '.inbounds[0].streamSettings.network' "$CONFIG")
    [ "$NET" = "xhttp" ]
}

@test "config.json inbound uses packet-up mode" {
    MODE=$(jq -r '.inbounds[0].streamSettings.xhttpSettings.mode' "$CONFIG")
    [ "$MODE" = "packet-up" ]
}

@test "config.json has placeholder UUID for setup replacement" {
    UUID=$(jq -r '.inbounds[0].settings.clients[0].id' "$CONFIG")
    [ "$UUID" = "PLACEHOLDER_UUID" ]
}

@test "config.json has sniffing enabled" {
    SNIFF=$(jq '.inbounds[0].sniffing.enabled' "$CONFIG")
    [ "$SNIFF" = "true" ]
}

@test "config.json blocks private IPs" {
    run jq -r '.routing.rules[] | select(.ip != null) | .ip[]' "$CONFIG"
    [ "$status" -eq 0 ]
    [[ "$output" == *"geoip:private"* ]]
}

@test "config.json blocks bittorrent" {
    run jq -r '.routing.rules[] | select(.protocol != null) | .protocol[]' "$CONFIG"
    [ "$status" -eq 0 ]
    [[ "$output" == *"bittorrent"* ]]
}

@test "config.json blocks ads" {
    run jq -r '.routing.rules[] | select(.domain != null) | .domain[]' "$CONFIG"
    [ "$status" -eq 0 ]
    [[ "$output" == *"category-ads-all"* ]]
}

@test "config.json direct outbound uses freedom protocol" {
    PROTO=$(jq -r '.outbounds[] | select(.tag == "direct") | .protocol' "$CONFIG")
    [ "$PROTO" = "freedom" ]
}

@test "config.json block outbound uses blackhole protocol" {
    PROTO=$(jq -r '.outbounds[] | select(.tag == "block") | .protocol' "$CONFIG")
    [ "$PROTO" = "blackhole" ]
}

@test "config.json log level is warning" {
    LEVEL=$(jq -r '.log.loglevel' "$CONFIG")
    [ "$LEVEL" = "warning" ]
}
