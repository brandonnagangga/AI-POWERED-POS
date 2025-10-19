@echo off
echo ========================================
echo   AI-POS System Deployment Script
echo ========================================
echo.

REM Check if .env exists
if not exist ".env" (
    echo Copying environment file...
    copy .env.example .env
    echo.
    echo IMPORTANT: Please configure your .env file with proper database credentials
    echo Press any key after configuring .env file...
    pause
    echo.
)

echo Installing PHP dependencies...
composer install --optimize-autoloader --no-dev
if %errorlevel% neq 0 (
    echo Error: Composer install failed
    pause
    exit /b 1
)

echo.
echo Installing Node.js dependencies...
npm install
if %errorlevel% neq 0 (
    echo Error: NPM install failed
    pause
    exit /b 1
)

echo.
echo Building frontend assets...
npm run build
if %errorlevel% neq 0 (
    echo Error: Asset build failed
    pause
    exit /b 1
)

echo.
echo Generating application key...
php artisan key:generate --force

echo.
echo Running database migrations...
php artisan migrate --force
if %errorlevel% neq 0 (
    echo Error: Database migration failed
    echo Please check your database configuration in .env file
    pause
    exit /b 1
)

echo.
echo Seeding sample data...
php artisan db:seed --force

echo.
echo Optimizing application...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo.
echo Creating storage symlink...
php artisan storage:link

echo.
echo ========================================
echo   Deployment Complete!
echo ========================================
echo.
echo Your AI-POS system is ready to use.
echo.
echo To start the application:
echo   php artisan serve
echo.
echo Then visit: http://localhost:8000
echo.
echo To start the AI service (optional):
echo   cd ai_service
echo   start.bat
echo.
echo ========================================
pause
