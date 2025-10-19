#!/usr/bin/env python3
"""
AI-Powered POS System - Machine Learning Service
Provides advanced sales predictions and inventory optimization
"""

from flask import Flask, request, jsonify
import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestRegressor
from sklearn.preprocessing import StandardScaler
from sklearn.model_selection import train_test_split
import mysql.connector
import os
from datetime import datetime, timedelta
import json
import logging

app = Flask(__name__)

# Configure logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

class SalesPredictionModel:
    def __init__(self):
        self.model = RandomForestRegressor(n_estimators=100, random_state=42)
        self.scaler = StandardScaler()
        self.is_trained = False
        
    def prepare_features(self, data):
        """Prepare features for the ML model"""
        features = []
        
        for _, row in data.iterrows():
            # Time-based features
            date = pd.to_datetime(row['sale_date'])
            day_of_week = date.dayofweek
            month = date.month
            day_of_month = date.day
            is_weekend = 1 if day_of_week >= 5 else 0
            
            # Product features
            product_id = row['product_id']
            price = row['price']
            
            # Historical features (if available)
            avg_daily_sales = row.get('avg_daily_sales', 0)
            
            feature_vector = [
                day_of_week, month, day_of_month, is_weekend,
                product_id, price, avg_daily_sales
            ]
            
            features.append(feature_vector)
            
        return np.array(features)
    
    def train(self, training_data):
        """Train the model with historical sales data"""
        try:
            if len(training_data) < 10:
                logger.warning("Insufficient training data")
                return False
                
            X = self.prepare_features(training_data)
            y = training_data['quantity_sold'].values
            
            # Split data
            X_train, X_test, y_train, y_test = train_test_split(
                X, y, test_size=0.2, random_state=42
            )
            
            # Scale features
            X_train_scaled = self.scaler.fit_transform(X_train)
            X_test_scaled = self.scaler.transform(X_test)
            
            # Train model
            self.model.fit(X_train_scaled, y_train)
            
            # Evaluate
            train_score = self.model.score(X_train_scaled, y_train)
            test_score = self.model.score(X_test_scaled, y_test)
            
            logger.info(f"Model trained - Train score: {train_score:.3f}, Test score: {test_score:.3f}")
            
            self.is_trained = True
            return True
            
        except Exception as e:
            logger.error(f"Training failed: {str(e)}")
            return False
    
    def predict(self, product_data):
        """Make sales predictions for products"""
        if not self.is_trained:
            return None
            
        try:
            X = self.prepare_features(product_data)
            X_scaled = self.scaler.transform(X)
            predictions = self.model.predict(X_scaled)
            
            # Ensure non-negative predictions
            predictions = np.maximum(predictions, 0)
            
            return predictions.tolist()
            
        except Exception as e:
            logger.error(f"Prediction failed: {str(e)}")
            return None

class DatabaseConnection:
    def __init__(self):
        self.config = {
            'host': os.getenv('DB_HOST', 'localhost'),
            'user': os.getenv('DB_USER', 'root'),
            'password': os.getenv('DB_PASSWORD', ''),
            'database': os.getenv('DB_NAME', 'ai_pos_system'),
            'port': int(os.getenv('DB_PORT', 3306))
        }
    
    def get_connection(self):
        try:
            return mysql.connector.connect(**self.config)
        except Exception as e:
            logger.error(f"Database connection failed: {str(e)}")
            return None
    
    def get_historical_sales_data(self, days_back=90):
        """Fetch historical sales data for training"""
        conn = self.get_connection()
        if not conn:
            return pd.DataFrame()
            
        try:
            query = """
            SELECT 
                si.product_id,
                DATE(s.created_at) as sale_date,
                SUM(si.quantity) as quantity_sold,
                p.price,
                AVG(si.quantity) OVER (
                    PARTITION BY si.product_id 
                    ORDER BY DATE(s.created_at) 
                    ROWS BETWEEN 6 PRECEDING AND CURRENT ROW
                ) as avg_daily_sales
            FROM sale_items si
            JOIN sales s ON si.sale_id = s.id
            JOIN products p ON si.product_id = p.id
            WHERE s.status = 'completed'
            AND s.created_at >= DATE_SUB(NOW(), INTERVAL %s DAY)
            GROUP BY si.product_id, DATE(s.created_at), p.price
            ORDER BY sale_date DESC
            """
            
            df = pd.read_sql(query, conn, params=[days_back])
            return df
            
        except Exception as e:
            logger.error(f"Failed to fetch historical data: {str(e)}")
            return pd.DataFrame()
        finally:
            conn.close()
    
    def get_products_for_prediction(self):
        """Get active products for prediction"""
        conn = self.get_connection()
        if not conn:
            return pd.DataFrame()
            
        try:
            query = """
            SELECT 
                id as product_id,
                name,
                price,
                stock_quantity,
                min_stock_level
            FROM products 
            WHERE is_active = 1
            """
            
            df = pd.read_sql(query, conn)
            return df
            
        except Exception as e:
            logger.error(f"Failed to fetch products: {str(e)}")
            return pd.DataFrame()
        finally:
            conn.close()

# Initialize components
db = DatabaseConnection()
prediction_model = SalesPredictionModel()

@app.route('/health', methods=['GET'])
def health_check():
    """Health check endpoint"""
    return jsonify({
        'status': 'healthy',
        'model_trained': prediction_model.is_trained,
        'timestamp': datetime.now().isoformat()
    })

@app.route('/train', methods=['POST'])
def train_model():
    """Train the prediction model with historical data"""
    try:
        logger.info("Starting model training...")
        
        # Fetch historical data
        historical_data = db.get_historical_sales_data()
        
        if historical_data.empty:
            return jsonify({
                'success': False,
                'message': 'No historical data available for training'
            }), 400
        
        # Train model
        success = prediction_model.train(historical_data)
        
        if success:
            return jsonify({
                'success': True,
                'message': 'Model trained successfully',
                'training_samples': len(historical_data)
            })
        else:
            return jsonify({
                'success': False,
                'message': 'Model training failed'
            }), 500
            
    except Exception as e:
        logger.error(f"Training endpoint error: {str(e)}")
        return jsonify({
            'success': False,
            'message': f'Training error: {str(e)}'
        }), 500

@app.route('/predict', methods=['POST'])
def predict_sales():
    """Generate sales predictions for products"""
    try:
        data = request.get_json()
        prediction_date = data.get('date', datetime.now().strftime('%Y-%m-%d'))
        
        if not prediction_model.is_trained:
            return jsonify({
                'success': False,
                'message': 'Model not trained. Please train the model first.'
            }), 400
        
        # Get products for prediction
        products = db.get_products_for_prediction()
        
        if products.empty:
            return jsonify({
                'success': False,
                'message': 'No products found for prediction'
            }), 400
        
        # Prepare prediction data
        products['sale_date'] = prediction_date
        products['avg_daily_sales'] = 0  # Will be calculated from historical data
        
        # Make predictions
        predictions = prediction_model.predict(products)
        
        if predictions is None:
            return jsonify({
                'success': False,
                'message': 'Prediction failed'
            }), 500
        
        # Format results
        results = []
        for i, (_, product) in enumerate(products.iterrows()):
            predicted_sales = max(0, round(predictions[i]))
            confidence = min(0.95, 0.6 + (predicted_sales / 100) * 0.3)  # Simple confidence calculation
            
            results.append({
                'product_id': int(product['product_id']),
                'product_name': product['name'],
                'predicted_sales': predicted_sales,
                'confidence_score': round(confidence, 3),
                'current_stock': int(product['stock_quantity']),
                'factors': {
                    'date': prediction_date,
                    'model_type': 'random_forest',
                    'price': float(product['price'])
                }
            })
        
        return jsonify({
            'success': True,
            'predictions': results,
            'prediction_date': prediction_date
        })
        
    except Exception as e:
        logger.error(f"Prediction endpoint error: {str(e)}")
        return jsonify({
            'success': False,
            'message': f'Prediction error: {str(e)}'
        }), 500

@app.route('/restock-suggestions', methods=['GET'])
def get_restock_suggestions():
    """Generate intelligent restock suggestions"""
    try:
        # Get current predictions
        prediction_response = predict_sales()
        
        if not prediction_response.get_json().get('success'):
            return jsonify({
                'success': False,
                'message': 'Failed to generate predictions for restock analysis'
            }), 500
        
        predictions = prediction_response.get_json()['predictions']
        suggestions = []
        
        for pred in predictions:
            current_stock = pred['current_stock']
            predicted_sales = pred['predicted_sales']
            
            # Calculate days of inventory remaining
            days_remaining = current_stock / max(1, predicted_sales) if predicted_sales > 0 else float('inf')
            
            # Determine if restock is needed
            should_restock = days_remaining < 7  # Less than a week of inventory
            
            if should_restock:
                urgency = 'high' if days_remaining < 3 else 'medium' if days_remaining < 5 else 'low'
                suggested_quantity = max(0, (predicted_sales * 14) - current_stock)  # 2 weeks supply
                
                suggestions.append({
                    'product_id': pred['product_id'],
                    'product_name': pred['product_name'],
                    'current_stock': current_stock,
                    'predicted_weekly_sales': predicted_sales * 7,
                    'days_remaining': round(days_remaining, 1),
                    'urgency': urgency,
                    'suggested_quantity': round(suggested_quantity),
                    'confidence': pred['confidence_score']
                })
        
        # Sort by urgency and days remaining
        suggestions.sort(key=lambda x: (x['urgency'] == 'high', x['days_remaining']))
        
        return jsonify({
            'success': True,
            'suggestions': suggestions,
            'total_products_analyzed': len(predictions),
            'products_needing_restock': len(suggestions)
        })
        
    except Exception as e:
        logger.error(f"Restock suggestions error: {str(e)}")
        return jsonify({
            'success': False,
            'message': f'Restock analysis error: {str(e)}'
        }), 500

@app.route('/chatbot', methods=['POST'])
def chatbot_query():
    """Handle chatbot queries about sales and inventory"""
    try:
        data = request.get_json()
        query = data.get('query', '').lower()
        
        # Simple keyword-based responses
        if 'best seller' in query or 'top selling' in query:
            # Get today's predictions and return top items
            prediction_response = predict_sales()
            if prediction_response.get_json().get('success'):
                predictions = prediction_response.get_json()['predictions']
                top_items = sorted(predictions, key=lambda x: x['predicted_sales'], reverse=True)[:3]
                
                response = "Today's predicted best sellers are:\n"
                for i, item in enumerate(top_items, 1):
                    response += f"{i}. {item['product_name']} ({item['predicted_sales']} units)\n"
                
                return jsonify({
                    'success': True,
                    'response': response,
                    'type': 'prediction'
                })
        
        elif 'low stock' in query or 'restock' in query:
            # Get restock suggestions
            suggestions_response = get_restock_suggestions()
            if suggestions_response.get_json().get('success'):
                suggestions = suggestions_response.get_json()['suggestions']
                
                if suggestions:
                    response = f"You have {len(suggestions)} items that need restocking:\n"
                    for item in suggestions[:3]:  # Show top 3
                        response += f"• {item['product_name']} ({item['days_remaining']} days left)\n"
                else:
                    response = "All your inventory levels look good! No urgent restocking needed."
                
                return jsonify({
                    'success': True,
                    'response': response,
                    'type': 'inventory'
                })
        
        else:
            # Default response
            return jsonify({
                'success': True,
                'response': "I can help you with sales predictions and inventory management. Try asking about 'best sellers today' or 'low stock items'.",
                'type': 'help'
            })
            
    except Exception as e:
        logger.error(f"Chatbot error: {str(e)}")
        return jsonify({
            'success': False,
            'message': f'Chatbot error: {str(e)}'
        }), 500

if __name__ == '__main__':
    # Auto-train model on startup if historical data is available
    try:
        historical_data = db.get_historical_sales_data()
        if not historical_data.empty:
            logger.info("Auto-training model on startup...")
            prediction_model.train(historical_data)
    except Exception as e:
        logger.warning(f"Auto-training failed: {str(e)}")
    
    # Start Flask app
    app.run(host='0.0.0.0', port=5000, debug=False)
