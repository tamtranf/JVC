# Script to start the Docker development environment (PowerShell)

param(
    [switch]$NoCache,
    [switch]$Verbose
)

Write-Host "Starting JCV Kameyama Inventory Development Environment..." -ForegroundColor Green
Write-Host ""

# Set the compose project name
$env:COMPOSE_PROJECT_NAME = "jcv_kameyama_inventory"

# Get the script directory and change to it
$scriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $scriptDir

# Build arguments
$buildArgs = "build"
if ($NoCache) {
    $buildArgs += " --no-cache"
    Write-Host "Building Docker images with --no-cache..." -ForegroundColor Yellow
} else {
    Write-Host "Building Docker images..." -ForegroundColor Yellow
}

if ($Verbose) {
    & docker-compose $buildArgs.Split()
} else {
    & docker-compose $buildArgs.Split() | Out-Null
}

if ($LASTEXITCODE -ne 0) {
    Write-Host "Failed to build Docker images!" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Starting containers..." -ForegroundColor Yellow

& docker-compose up -d

if ($LASTEXITCODE -ne 0) {
    Write-Host "Failed to start containers!" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Development environment started successfully!" -ForegroundColor Green
Write-Host ""
Write-Host "Access your application at: http://localhost:8090" -ForegroundColor Cyan
Write-Host "Database admin at: http://localhost:8091" -ForegroundColor Cyan
Write-Host ""
Write-Host "To attach to the container, run: .\attach.ps1" -ForegroundColor Magenta
