# AI-Powered Café POS & Inventory Assistant

A comprehensive Point of Sale (POS) system with integrated AI sales prediction and intelligent inventory management, built with Laravel and TailwindCSS.

## 🚀 Features

### Core POS Functionality
- **Modern Dashboard** - Real-time sales analytics and business insights
- **Point of Sale Interface** - Intuitive product selection and checkout system
- **Inventory Management** - Track stock levels with automated alerts
- **Customer Management** - Customer profiles and purchase history
- **Sales Reporting** - Comprehensive analytics and reporting tools

### AI-Powered Features
- **Sales Predictions** - Machine learning-based forecasting for menu items
- **Smart Inventory Suggestions** - AI-driven restock recommendations
- **Demand Forecasting** - Predict sales based on time, weather, and seasonal patterns
- **Customer Insights** - AI analysis of customer preferences and behavior
- **Chatbot Assistant** - Natural language queries for business insights

### Technical Features
- **Responsive Design** - Works seamlessly on desktop, tablet, and mobile
- **Real-time Updates** - Live inventory and sales data
- **Secure Transactions** - Robust payment processing and data protection
- **Multi-location Support** - Manage multiple store locations
- **API Integration** - RESTful APIs for third-party integrations

## 🛠️ Technology Stack

- **Backend**: Laravel 11 (PHP)
- **Frontend**: TailwindCSS, Blade Templates, Chart.js
- **Database**: MySQL
- **AI/ML**: Python with scikit-learn, TensorFlow, pandas
- **Cache**: Redis (optional)
- **Queue**: Laravel Queues for background processing

## 📋 Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & npm
- MySQL 8.0 or higher
- Python 3.8+ (for AI features)

## 🚀 Installation

### 1. Clone and Setup Laravel Application

```bash
# Navigate to the project directory
cd ai-pos-system

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 2. Database Setup

```bash
# Configure your database in .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_pos_system
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Run migrations and seed sample data
php artisan migrate --seed
```

### 3. Build Frontend Assets

```bash
# Install TailwindCSS and build assets
npm run build

# For development with hot reload
npm run dev
```

### 4. Setup AI Service (Optional but Recommended)

```bash
# Navigate to AI service directory
cd ai_service

# Create Python virtual environment
python -m venv venv

# Activate virtual environment
# Windows:
venv\Scripts\activate
# macOS/Linux:
source venv/bin/activate

# Install Python dependencies
pip install -r requirements.txt

# Configure database connection for AI service
# Create .env file in ai_service directory with database credentials

# Start AI service
python app.py
```

### 5. Start the Application

```bash
# Start Laravel development server
php artisan serve

# The application will be available at http://localhost:8000
```

## 📊 Usage

### Dashboard
- Access comprehensive business analytics
- View real-time sales metrics
- Monitor inventory levels
- Get AI-powered insights

### Point of Sale
- Navigate to `/pos` for the POS interface
- Select products and add to cart
- Process payments (cash, card, digital wallet)
- Generate receipts and manage transactions

### Inventory Management
- Monitor stock levels at `/inventory`
- Set minimum stock thresholds
- Receive AI-powered restock suggestions
- Track inventory movements and logs

### AI Features
- **Sales Predictions**: Automatic daily forecasting
- **Inventory Optimization**: Smart restock timing
- **Customer Insights**: Behavior analysis and preferences
- **Chatbot**: Ask questions like "What are today's best sellers?"

## 🤖 AI Integration

The system includes a Python-based AI service that provides:

### Machine Learning Models
- **Random Forest Regressor** for sales prediction
- **Time Series Analysis** for demand forecasting
- **Customer Segmentation** for targeted insights

### Prediction Factors
- Historical sales data
- Day of week and seasonal patterns
- Weather conditions (with API integration)
- Special events and holidays
- Product pricing and promotions

### API Endpoints
- `POST /train` - Train ML models with historical data
- `POST /predict` - Generate sales predictions
- `GET /restock-suggestions` - Get inventory recommendations
- `POST /chatbot` - Natural language query processing

## 📱 Screenshots

The system features a modern, responsive design matching the provided dashboard mockup with:
- Clean sidebar navigation
- Real-time metrics cards
- Interactive charts and graphs
- Mobile-optimized interface

## 🔧 Configuration

### Environment Variables
```env
# Application
APP_NAME="AI POS System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_pos_system
DB_USERNAME=root
DB_PASSWORD=

# AI Service
AI_SERVICE_URL=http://localhost:5000
AI_PREDICTIONS_ENABLED=true

# Cache (Optional)
CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

## 🧪 Sample Data

The system includes comprehensive sample data:
- **Categories**: Beverages, Food, Desserts
- **Products**: Coffee drinks, pastries, sandwiches with realistic pricing
- **Customers**: Sample customer profiles with purchase history
- **Sales**: 50+ sample transactions for testing and AI training

## 🔒 Security Features

- CSRF protection on all forms
- SQL injection prevention with Eloquent ORM
- XSS protection with Blade templating
- Secure session management
- Input validation and sanitization

## 📈 Performance Optimization

- Database query optimization with eager loading
- Caching for frequently accessed data
- Optimized asset compilation with Vite
- Background job processing for heavy operations

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

For support and questions:
- Create an issue in the GitHub repository
- Check the documentation in the `/docs` folder
- Review the API documentation for integration details

## 🔮 Future Enhancements

- Mobile app for iOS and Android
- Advanced analytics with machine learning insights
- Integration with accounting software
- Multi-currency support
- Advanced reporting and business intelligence
- Voice-activated POS commands
- Facial recognition for customer identification
