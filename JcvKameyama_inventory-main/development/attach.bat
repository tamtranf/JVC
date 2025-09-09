@echo off
REM Script to attach to the running development container (Windows Batch)

set CONTAINER_NAME=jcv_kameyama_inventory_app

echo Attaching to development container: %CONTAINER_NAME%
echo Use 'dev-tools' command for development tasks
echo Use Ctrl+P+Q to detach from container
echo.

docker exec -it %CONTAINER_NAME% /bin/bash
