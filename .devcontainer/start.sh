#!/bin/bash
set -euo pipefail

if ! command -v xray &>/dev/null; then
    echo "[NikVPN] Error: xray binary not found. Setup may have failed." >&2
    exit 1
fi

if [ ! -f /etc/xray/config.json ]; then
    echo "[NikVPN] Error: Xray config not found at /etc/xray/config.json." >&2
    exit 1
fi

tmux kill-session -t nikvpn 2>/dev/null || true

if ! tmux new-session -d -s nikvpn; then
    echo "[NikVPN] Error: Failed to create tmux session." >&2
    exit 1
fi

tmux send-keys -t nikvpn "sudo /usr/local/bin/xray run -c /etc/xray/config.json &>/tmp/xray.log" Enter
sleep 2

if ! pgrep -f "xray run" >/dev/null; then
    echo "[NikVPN] Error: Xray process failed to start. Check /tmp/xray.log for details:" >&2
    tail -20 /tmp/xray.log 2>/dev/null >&2 || true
    exit 1
fi

if ! show-link.sh; then
    echo "[NikVPN] Warning: Could not display connection link." >&2
fi

tmux new-window -t nikvpn -n keepalive
tmux send-keys -t nikvpn:keepalive "while true; do curl -s --max-time 5 https://github.com/ -o /dev/null; sleep 180; done" Enter

echo "[NikVPN] Xray is running in background (tmux session: nikvpn)"
echo "[NikVPN] View logs: tmux attach -t nikvpn"
