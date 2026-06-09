#!/bin/bash

# shellcheck source=common.sh
. "$(dirname "$0")/common.sh"

tmux kill-session -t "$TMUX_SESSION" 2>/dev/null || true
tmux new-session -d -s "$TMUX_SESSION"
tmux send-keys -t "$TMUX_SESSION" "sudo ${XRAY_BIN} run -c ${XRAY_CONFIG} &>${XRAY_LOG}" Enter
sleep 2
show-link.sh
tmux new-window -t "$TMUX_SESSION" -n keepalive
tmux send-keys -t "${TMUX_SESSION}:keepalive" "while true; do curl -s --max-time 5 ${KEEPALIVE_URL} -o /dev/null; sleep ${KEEPALIVE_INTERVAL}; done" Enter
log "Xray is running in background (tmux session: ${TMUX_SESSION})"
log "View logs: tmux attach -t ${TMUX_SESSION}"
