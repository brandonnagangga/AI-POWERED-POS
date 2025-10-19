@echo off
echo Starting AI POS Service...

REM Check if virtual environment exists
if not exist "venv" (
    echo Creating Python virtual environment...
    py -m venv venv
)

REM Activate virtual environment
call venv\Scripts\activate

REM Install dependencies
echo Installing Python dependencies...
pip install -r requirements.txt

REM Copy environment file if it doesn't exist
if not exist ".env" (
    if exist ".env.example" (
        copy .env.example .env
        echo Please configure your .env file with database credentials
        pause
    )
)

REM Start the AI service
echo Starting AI service on http://localhost:5000
echo Service is running in the background...
echo Close this window to stop the service.
echo.
venv\Scripts\python app_simple.py
