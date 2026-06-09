#!/usr/bin/env bats

# Tests for Dockerfile correctness

setup() {
    export DOCKERFILE="${BATS_TEST_DIRNAME}/../.devcontainer/Dockerfile"
}

@test "Dockerfile exists and is not empty" {
    [ -s "$DOCKERFILE" ]
}

@test "Dockerfile uses debian:bookworm-slim base" {
    head -1 "$DOCKERFILE" | grep -q "FROM debian:bookworm-slim"
}

@test "Dockerfile installs required packages" {
    grep -q "curl" "$DOCKERFILE"
    grep -q "unzip" "$DOCKERFILE"
    grep -q "uuid-runtime" "$DOCKERFILE"
    grep -q "tmux" "$DOCKERFILE"
    grep -q "jq" "$DOCKERFILE"
    grep -q "ca-certificates" "$DOCKERFILE"
}

@test "Dockerfile creates /etc/xray directory" {
    grep -q "mkdir -p /etc/xray" "$DOCKERFILE"
}

@test "Dockerfile copies config.json to /etc/xray/" {
    grep -q "COPY config.json /etc/xray/config.json" "$DOCKERFILE"
}

@test "Dockerfile copies and runs setup.sh" {
    grep -q "COPY setup.sh" "$DOCKERFILE"
    grep -q "setup.sh" "$DOCKERFILE"
}

@test "Dockerfile copies show-link.sh to /usr/local/bin/" {
    grep -q "COPY show-link.sh /usr/local/bin/show-link.sh" "$DOCKERFILE"
}

@test "Dockerfile copies start.sh to /usr/local/bin/" {
    grep -q "COPY start.sh /usr/local/bin/start.sh" "$DOCKERFILE"
}

@test "Dockerfile makes scripts executable" {
    grep -q "chmod +x /usr/local/bin/show-link.sh" "$DOCKERFILE"
    grep -q "chmod +x /usr/local/bin/start.sh" "$DOCKERFILE"
}

@test "Dockerfile exposes port 443" {
    grep -q "EXPOSE 443" "$DOCKERFILE"
}

@test "Dockerfile CMD runs xray with config" {
    grep -q 'CMD.*xray.*run.*-c.*/etc/xray/config.json' "$DOCKERFILE"
}

@test "Dockerfile cleans apt cache to reduce image size" {
    grep -q "rm -rf /var/lib/apt/lists" "$DOCKERFILE"
}
