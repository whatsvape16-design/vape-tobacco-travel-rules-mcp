#!/bin/sh
set -eu
export PATH="$PATH:/opt/homebrew/bin:/usr/local/bin:$HOME/.local/bin"
command -v claude >/dev/null || { echo "claude CLI not found. See README.md."; exit 1; }
if claude mcp get travel-rules >/dev/null 2>&1; then
    echo "travel-rules already exists. No settings changed."
    exit 0
fi
claude mcp add --transport http --scope user travel-rules https://2mlvape.com/travel-api/mcp/
echo "Start a new Claude-Code session to use travel-rules."
