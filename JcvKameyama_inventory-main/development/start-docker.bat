@echo off
REM Script to start the Docker development environment (Windows Batch)

echo Starting JCV Kameyama Inventory Development Environment...
echo.

REM Set the compose project name
set COMPOSE_PROJECT_NAME=jcv_kameyama_inventory

REM Change to development directory
cd /d "%~dp0"

echo Building Docker images...
docker-compose build --no-cache

echo.
echo Starting containers...
docker-compose up -d

echo.
echo Development environment started!
echo.
echo Access your application at: http://localhost:8090
echo Database admin at: http://localhost:8091
echo.
echo To attach to the container, run: attach.bat
echo.
