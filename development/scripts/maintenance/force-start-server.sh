#!/bin/bash

echo "🇸🇳 SENID Laravel Server - Force Start on Port 8000"
echo "=================================================="

# Kill any process using port 8000
echo "🔍 Checking for processes on port 8000..."
PID=$(lsof -ti:8000)

if [ ! -z "$PID" ]; then
    echo "⚠️  Found process $PID using port 8000"
    echo "🔪 Killing process..."
    kill -9 $PID
    sleep 1
    echo "✅ Process killed"
else
    echo "✅ Port 8000 is free"
fi

# Ensure MAMP MySQL is running
echo ""
echo "🐬 Checking MAMP MySQL..."
if ! pgrep -f "MAMP/bin/mysql"; then
    echo "⚠️  MAMP MySQL not running"
    echo "🚀 Starting MAMP..."
    open /Applications/MAMP/MAMP.app
    echo "⏳ Waiting for MySQL to start..."
    sleep 10
fi

# Update .env with MAMP MySQL settings
echo ""
echo "📝 Updating .env with MAMP settings..."
sed -i '' 's/DB_HOST=.*/DB_HOST=127.0.0.1/' .env
sed -i '' 's/DB_PORT=.*/DB_PORT=8889/' .env
sed -i '' 's/DB_USERNAME=.*/DB_USERNAME=root/' .env
sed -i '' 's/DB_PASSWORD=.*/DB_PASSWORD=root/' .env

# Clear Laravel caches
echo ""
echo "🧹 Clearing Laravel caches..."
/opt/homebrew/bin/php artisan config:clear
/opt/homebrew/bin/php artisan view:clear
/opt/homebrew/bin/php artisan cache:clear
/opt/homebrew/bin/php artisan route:clear

# Start the server
echo ""
echo "🚀 Starting server on http://0.0.0.0:8000 (accessible remotely)"
echo "=================================================="
/opt/homebrew/bin/php artisan serve --host=0.0.0.0 --port=8000
