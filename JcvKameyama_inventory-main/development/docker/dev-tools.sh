#!/bin/bash

# Development tools script for JCV Kameyama Inventory
# Run this script inside the container for common development tasks

set -e

show_help() {
    echo "JCV Kameyama Inventory - Development Tools"
    echo ""
    echo "Usage: $0 [command]"
    echo ""
    echo "Commands:"
    echo "  install     Install PHP and Node.js dependencies"
    echo "  php         Run PHP commands (composer, artisan, etc.)"
    echo "  npm         Run npm commands"
    echo "  build       Build assets for production"
    echo "  dev         Start development servers"
    echo "  test        Run tests"
    echo "  lint        Run linting"
    echo "  format      Format code"
    echo "  shell       Open bash shell"
    echo "  help        Show this help"
    echo ""
    echo "Examples:"
    echo "  $0 install"
    echo "  $0 php artisan migrate"
    echo "  $0 npm run dev"
    echo "  $0 build"
}

install_deps() {

    # give permissions to the storage directory
    chmod 777 storage/
    chmod 777 -R storage/

    # give permissions to the bootstrap/cache directory
    chmod 777 bootstrap/cache/
    chmod 777 -R bootstrap/cache/

    echo "Installing PHP dependencies..."
    # Disable git safe directory check entirely
    git config --global --add safe.directory "*"
    composer install --ignore-platform-req=ext-zip

    echo "Installing Node.js dependencies..."
    npm install

    echo "Installation complete!"
}

run_php() {
    if [ $# -eq 0 ]; then
        echo "Usage: $0 php [command]"
        echo "Examples:"
        echo "  $0 php artisan migrate"
        echo "  $0 php composer update"
        exit 1
    fi

    case "$1" in
        artisan)
            shift
            php artisan "$@"
            ;;
        composer)
            shift
            composer "$@"
            ;;
        *)
            php "$@"
            ;;
    esac
}

run_npm() {
    if [ $# -eq 0 ]; then
        echo "Usage: $0 npm [command]"
        echo "Examples:"
        echo "  $0 npm run dev"
        echo "  $0 npm install package-name"
        exit 1
    fi
    npm "$@"
}

build_assets() {
    echo "Building assets for production..."
    npm run build
}

start_dev() {
    echo "Starting development servers..."
    echo "Note: Laravel development server and Vite dev server are running"
    echo "You can access the application at http://localhost:8090"
}

run_tests() {
    echo "Running tests..."
    php artisan test
}

run_lint() {
    echo "Running linting..."
    npm run lint
}

format_code() {
    echo "Formatting code..."
    npm run format
}

open_shell() {
    echo "Opening bash shell..."
    exec /bin/bash
}

case "${1:-help}" in
    install)
        install_deps
        ;;
    php)
        shift
        run_php "$@"
        ;;
    npm)
        shift
        run_npm "$@"
        ;;
    build)
        build_assets
        ;;
    dev)
        start_dev
        ;;
    test)
        run_tests
        ;;
    lint)
        run_lint
        ;;
    format)
        format_code
        ;;
    shell)
        open_shell
        ;;
    help|--help|-h)
        show_help
        ;;
    *)
        echo "Unknown command: $1"
        echo ""
        show_help
        exit 1
        ;;
esac
