#!/bin/bash

echo "Starting AI POS Service..."

# Check if virtual environment exists
if [ ! -d "venv" ]; then
    echo "Creating Python virtual environment..."
    python3 -m venv venv
fi

# Activate virtual environment
source venv/bin/activate

# Install dependencies
echo "Installing Python dependencies..."
pip install -r requirements.txt

# Copy environment file if it doesn't exist
if [ ! -f ".env" ]; then
    if [ -f ".env.example" ]; then
        cp .env.example .env
        echo "Please configure your .env file with database credentials"
        read -p "Press enter to continue..."
    fi
fi

# Start the AI service
echo "Starting AI service on http://localhost:5000"
python app.py
