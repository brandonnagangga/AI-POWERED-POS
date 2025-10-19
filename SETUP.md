# AI-POS System Setup Guide

## Quick Start (Windows)

### 1. Prerequisites
- Install [XAMPP](https://www.apachefriends.org/) or similar (includes PHP, MySQL)
- Install [Composer](https://getcomposer.org/)
- Install [Node.js](https://nodejs.org/)
- Install [Python 3.8+](https://www.python.org/)

### 2. Database Setup
1. Start XAMPP and ensure MySQL is running
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Create a new database named `ai_pos_system`

### 3. Laravel Application Setup
```bash
# Navigate to project directory
cd ai-pos-system

# Install PHP dependencies
composer install

# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
# Edit .env and set:
DB_DATABASE=ai_pos_system
DB_USERNAME=root
DB_PASSWORD=

# Run migrations and seed data
php artisan migrate --seed

# Install and build frontend assets
npm install
npm run build
```

### 4. Start the Application
```bash
# Start Laravel server
php artisan serve
```

Visit http://localhost:8000 to access the POS system.

### 5. Optional: AI Service Setup
```bash
# Navigate to AI service directory
cd ai_service

# Run the Windows startup script
start.bat
```

The AI service will be available at http://localhost:5000

## Features Overview

### Dashboard (/)
- Real-time sales analytics
- Inventory overview
- AI-powered insights
- Business metrics

### Point of Sale (/pos)
- Product catalog with categories
- Shopping cart functionality
- Multiple payment methods
- Receipt generation

### Inventory Management (/inventory)
- Stock level monitoring
- Low stock alerts
- AI restock suggestions
- Inventory logging

### Reports (/reports)
- Sales analytics
- Customer insights
- Inventory reports
- AI predictions accuracy

## Sample Data

The system comes with pre-loaded sample data:
- **Products**: Coffee, pastries, sandwiches with realistic pricing
- **Categories**: Beverages, Food, Desserts
- **Customers**: Sample customer profiles
- **Sales**: 50+ sample transactions for testing

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Ensure MySQL is running in XAMPP
   - Check database credentials in `.env`
   - Verify database `ai_pos_system` exists

2. **Composer Install Fails**
   - Ensure PHP extensions are enabled: `php_pdo_mysql`, `php_mbstring`, `php_openssl`
   - Run `composer install --no-dev` for production

3. **NPM Build Fails**
   - Delete `node_modules` and `package-lock.json`
   - Run `npm install` again
   - Ensure Node.js version is 16+ 

4. **AI Service Won't Start**
   - Ensure Python 3.8+ is installed
   - Check if port 5000 is available
   - Configure database credentials in `ai_service/.env`

### Performance Tips

1. **Enable Caching**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

2. **Optimize Database**
   - Add indexes for frequently queried columns
   - Use database connection pooling for high traffic

3. **Frontend Optimization**
   ```bash
   npm run build  # Production build with minification
   ```

## Security Considerations

1. **Production Deployment**
   - Set `APP_ENV=production` in `.env`
   - Set `APP_DEBUG=false`
   - Use strong database passwords
   - Enable HTTPS

2. **File Permissions**
   - Ensure `storage/` and `bootstrap/cache/` are writable
   - Set proper file permissions (755 for directories, 644 for files)

## API Documentation

### AI Service Endpoints

- `GET /health` - Service health check
- `POST /train` - Train ML models
- `POST /predict` - Generate predictions
- `GET /restock-suggestions` - Get inventory suggestions
- `POST /chatbot` - Chatbot queries

### Laravel API Routes

- `GET /api/products` - List products
- `GET /api/sales` - Sales data
- `GET /api/inventory` - Inventory status
- `POST /api/pos/checkout` - Process sale

## Support

For issues and questions:
1. Check this setup guide
2. Review error logs in `storage/logs/`
3. Consult Laravel documentation
4. Check AI service logs for ML-related issues

## Next Steps

1. Customize the dashboard for your business needs
2. Add your actual product catalog
3. Configure payment gateways
4. Set up automated backups
5. Deploy to production server
6. Train AI models with real sales data
