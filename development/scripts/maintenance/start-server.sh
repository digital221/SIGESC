#!/bin/bash

# SENID Laravel Server Startup Script
# This script starts the Laravel development server with PHP 8.2

echo "🇸🇳 Starting SENID Laravel Server..."
echo "Using PHP 8.2 for compatibility"

# Kill any process using port 8000
echo "🔍 Checking for processes on port 8000..."
PID=$(lsof -ti:8000)

if [ ! -z "$PID" ]; then
    echo "⚠️  Found process $PID using port 8000"
    echo "🔪 Killing process..."
    kill -9 $PID
    sleep 1
    echo "✅ Process killed"
fi

# Clear caches
echo "🧹 Clearing caches..."
/opt/homebrew/bin/php artisan config:clear
/opt/homebrew/bin/php artisan view:clear
/opt/homebrew/bin/php artisan cache:clear

# Start server on port 8000 (accessible remotely)
echo "🚀 Starting server on http://0.0.0.0:8000 (accessible remotely)"
/opt/homebrew/bin/php artisan serve --host=0.0.0.0 --port=8000
