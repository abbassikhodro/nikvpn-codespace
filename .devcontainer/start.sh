#!/bin/bash
set -e

# Generate UUID at runtime so it is never baked into Docker image layers.
# The config ships with PLACEHOLDER_UUID which is replaced on first boot.
if grep -q 'PLACEHOLDER_UUID' /etc/xray/config.json; then
    UUID=$(uuidgen)
    sudo sed -i "s/PLACEHOLDER_UUID/${UUID}/" /etc/xray/config.json
    sudo chmod 600 /etc/xray/config.json
    echo "[NikVPN] Generated authentication UUID for this session."
fi

tmux kill-session -t nikvpn 2>/dev/null || true
tmux new-session -d -s nikvpn
tmux send-keys -t nikvpn "sudo /usr/local/bin/xray run -c /etc/xray/config.json &>/tmp/xray.log" Enter
sleep 2
show-link.sh
tmux new-window -t nikvpn -n keepalive
tmux send-keys -t nikvpn:keepalive "while true; do curl -s --max-time 5 https://github.com/ -o /dev/null; sleep 180; done" Enter
echo "[NikVPN] Xray is running in background (tmux session: nikvpn)"
echo "[NikVPN] View logs: tmux attach -t nikvpn"
