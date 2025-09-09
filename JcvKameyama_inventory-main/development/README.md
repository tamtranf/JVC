# JCV Kameyama Inventory - Development Environment

This directory contains the Docker development environment for the JCV Kameyama Inventory project.

## Overview

The development environment runs everything in a single container with:

- PHP 8.2 + Laravel 11
- Node.js 20.x + Vue.js 3 + Inertia.js
- Laravel development server
- MySQL database (separate container)
- Vite development server with HMR

## Quick Start

1. **Start the environment:**

   ```bash
   ./start-docker.sh
   ```

2. **Attach to the container:**

   ```bash
   ./attach.sh
   ```

3. **Inside the container, use the development tools:**
   ```bash
   dev-tools help
   ```

## Available Commands

### Starting/Stopping

#### Linux/macOS

```bash
# Start all services
./start-docker.sh

# Stop all services
cd development && docker-compose down

# Rebuild and restart
cd development && docker-compose up --build
```

#### Windows (Command Prompt)

```batch
# Start all services
start-docker.bat

# Stop all services
cd development && docker-compose down

# Rebuild and restart
cd development && docker-compose up --build
```

#### Windows (PowerShell)

```powershell
# Start all services
.\start-docker.ps1

# Start with no cache rebuild
.\start-docker.ps1 -NoCache

# Start with verbose output
.\start-docker.ps1 -Verbose

# Stop all services
cd development; docker-compose down

# Rebuild and restart
cd development; docker-compose up --build
```

### Development Workflow

#### Linux/macOS

```bash
# Attach to container
./attach.sh

# Install dependencies (first time or after changes)
dev-tools install
```

#### Windows (Command Prompt)

```batch
# Attach to container
attach.bat

# Install dependencies (first time or after changes)
dev-tools install
```

#### Windows (PowerShell)

```powershell
# Attach to container
.\attach.ps1

# Install dependencies (first time or after changes)
dev-tools install
```

# Start development servers

dev-tools dev

# Run Laravel commands

dev-tools php artisan migrate
dev-tools php artisan make:model Product

# Run npm commands

dev-tools npm run dev
dev-tools npm install package-name

# Build for production

dev-tools build

# Run tests

dev-tools test

# Lint and format code

dev-tools lint
dev-tools format

````

### Direct Container Access

```bash
# Attach to container
docker exec -it jcv_kameyama_inventory_app /bin/bash

# Run commands directly
docker exec jcv_kameyama_inventory_app php artisan migrate
docker exec jcv_kameyama_inventory_app npm run build
````

## Services

- **Application**: http://localhost:8090
- **Database Admin**: http://localhost:8091
- **Vite Dev Server**: http://localhost:5173 (internal)

## Development Tools Included

- **Editors**: vim, nano
- **Monitoring**: htop
- **Utilities**: tree, wget, curl, git
- **Build Tools**: build-essential, python3, pip
- **Development Scripts**: dev-tools command

## File Structure

```
development/
├── docker-compose.yml    # Docker Compose configuration
├── Dockerfile           # Main container definition
├── start-docker.sh      # Convenience startup script (Linux/macOS)
├── start-docker.bat     # Convenience startup script (Windows CMD)
├── start-docker.ps1     # Convenience startup script (Windows PowerShell)
├── attach.sh           # Script to attach to container (Linux/macOS)
├── attach.bat          # Script to attach to container (Windows CMD)
├── attach.ps1          # Script to attach to container (Windows PowerShell)
├── README.md           # This file
└── docker/
    ├── start.sh         # Container startup script
    └── dev-tools.sh     # Development tools script
```

## Windows Prerequisites

Before using the Windows scripts, ensure you have:

### Command Prompt (.bat files)

- Docker Desktop installed and running
- Command Prompt or PowerShell with administrator privileges

### PowerShell (.ps1 files)

- PowerShell 5.1 or higher
- Docker Desktop installed and running
- Execution policy allowing script execution:
  ```powershell
  Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
  ```

## Database

The MySQL database runs in a separate container. Database files are persisted in a Docker volume.

- **Host**: mysql (from app container)
- **Database**: shin_telemasu
- **Username**: dev
- **Password**: dev

## Hot Module Replacement (HMR)

Vue.js development with Vite includes HMR. Changes to Vue components will be automatically reflected in the browser without manual refresh.

## Production Build

To build assets for production:

```bash
dev-tools build
```

This will compile and minify your Vue.js application for production deployment.

## Troubleshooting

### Container won't start

```bash
# Check logs
cd development && docker-compose logs app

# Rebuild container
cd development && docker-compose up --build --force-recreate
```

### Dependencies not installing

```bash
# Clear caches and reinstall
docker exec jcv_kameyama_inventory_app rm -rf node_modules vendor
./attach.sh
dev-tools install
```

### Permission issues

```bash
# Fix permissions
docker exec jcv_kameyama_inventory_app chown -R dev:dev /var/www
```

## Tips

- The `dev-tools` script provides shortcuts for common development tasks
- Use `Ctrl+P+Q` to detach from container without stopping it
- Changes to PHP files require page refresh (Laravel doesn't have HMR)
- Vue.js components support HMR automatically
- Database changes persist between container restarts
