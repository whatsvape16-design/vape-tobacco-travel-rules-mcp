#!/bin/sh
set -eu
export PATH="$PATH:/opt/homebrew/bin:/usr/local/bin:$HOME/.local/bin"
command -v codex >/dev/null || { echo "codex CLI not found. See README.md."; exit 1; }
if codex mcp get travel-rules >/dev/null 2>&1; then
    echo "travel-rules already exists. No settings changed."
    exit 0
fi
codex mcp add travel-rules --url https://2mlvape.com/travel-api/mcp/
echo "Start a new Codex session to use travel-rules."
