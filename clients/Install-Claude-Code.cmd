@echo off
where claude >nul 2>&1
if errorlevel 1 (
 echo claude CLI not found. See README.md.
 pause
 exit /b 1
)
call claude mcp get travel-rules >nul 2>&1
if not errorlevel 1 (
 echo travel-rules already exists. No settings changed.
 pause
 exit /b 0
)
call claude mcp add --transport http --scope user travel-rules https://2mlvape.com/travel-api/mcp/
if errorlevel 1 (
 echo Registration failed.
 pause
 exit /b 1
)
echo Start a new Claude-Code session to use travel-rules.
pause
