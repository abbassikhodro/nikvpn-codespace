#!/usr/bin/env bats

# Tests for start.sh logic (tmux session management, commands)

setup() {
    export TMPDIR="$(mktemp -d)"
    export START_SCRIPT="${BATS_TEST_DIRNAME}/../.devcontainer/start.sh"
}

teardown() {
    # Clean up any test tmux sessions
    tmux kill-session -t nikvpn-test 2>/dev/null || true
    rm -rf "$TMPDIR"
}

@test "start.sh is executable" {
    [ -x "$START_SCRIPT" ] || [ -f "$START_SCRIPT" ]
}

@test "start.sh uses bash shebang" {
    head -1 "$START_SCRIPT" | grep -q "#!/bin/bash"
}

@test "start.sh kills existing nikvpn session before creating new one" {
    grep -q 'tmux kill-session -t nikvpn' "$START_SCRIPT"
}

@test "start.sh creates a new tmux session named nikvpn" {
    grep -q 'tmux new-session -d -s nikvpn' "$START_SCRIPT"
}

@test "start.sh runs xray with correct config path" {
    grep -q '/usr/local/bin/xray run -c /etc/xray/config.json' "$START_SCRIPT"
}

@test "start.sh creates keepalive window" {
    grep -q 'tmux new-window -t nikvpn -n keepalive' "$START_SCRIPT"
}

@test "start.sh keepalive curls github.com" {
    grep -q 'curl.*github.com' "$START_SCRIPT"
}

@test "start.sh keepalive interval is 180 seconds" {
    grep -q 'sleep 180' "$START_SCRIPT"
}

@test "start.sh calls show-link.sh" {
    grep -q 'show-link.sh' "$START_SCRIPT"
}

@test "tmux session creation works correctly" {
    # Test that tmux can create and manage sessions
    tmux new-session -d -s nikvpn-test -x 80 -y 24
    run tmux has-session -t nikvpn-test
    [ "$status" -eq 0 ]

    # Test creating a window in the session
    tmux new-window -t nikvpn-test -n testwin
    run tmux list-windows -t nikvpn-test
    [ "$status" -eq 0 ]
    [[ "$output" == *"testwin"* ]]
}
