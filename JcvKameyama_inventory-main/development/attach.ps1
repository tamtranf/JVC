# Script to attach to the running development container (PowerShell)

param(
    [string]$ContainerName = "jcv_kameyama_inventory_app"
)

Write-Host "Attaching to development container: $ContainerName" -ForegroundColor Green
Write-Host "Use 'dev-tools' command for development tasks" -ForegroundColor Yellow
Write-Host "Use Ctrl+P+Q to detach from container" -ForegroundColor Yellow
Write-Host ""

# Start the container shell
docker exec -it $ContainerName /bin/bash
