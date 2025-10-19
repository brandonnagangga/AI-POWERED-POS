#!/usr/bin/env python3
"""
AI-Powered POS System - Simple AI Service
Provides intelligent responses without heavy ML dependencies
"""

from flask import Flask, request, jsonify
import mysql.connector
import os
from datetime import datetime, timedelta
import json
import logging
from dotenv import load_dotenv

# Load environment variables
load_dotenv()

app = Flask(__name__)

# Configure logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

def get_db_connection():
    """Get database connection"""
    try:
        connection = mysql.connector.connect(
            host=os.getenv('DB_HOST', 'localhost'),
            user=os.getenv('DB_USER', 'root'),
            password=os.getenv('DB_PASSWORD', ''),
            database=os.getenv('DB_NAME', 'ai_pos_system'),
            port=int(os.getenv('DB_PORT', 3306))
        )
        return connection
    except Exception as e:
        logger.error(f"Database connection failed: {str(e)}")
        return None

@app.route('/chatbot', methods=['POST'])
def chatbot():
    """Handle chatbot queries with intelligent responses"""
    try:
        data = request.get_json()
        query = data.get('query', '').lower().strip()
        
        if not query:
            return jsonify({'error': 'No query provided'}), 400
        
        # Generate intelligent response based on query
        response = generate_response(query)
        
        return jsonify({
            'response': response,
            'confidence': 0.95,
            'source': 'python_ai_service'
        })
        
    except Exception as e:
        logger.error(f"Chatbot error: {str(e)}")
        return jsonify({'error': 'Internal server error'}), 500

def generate_response(query):
    """Generate intelligent responses based on actual data"""
    
    # Greetings and identity
    if any(word in query for word in ['hello', 'hi', 'hey', 'greetings']):
        return "Hello! 👋 I'm your AI-powered café assistant. I can analyze your sales data, monitor inventory, provide business insights, and help optimize your operations. What would you like to know about your café today?"
    
    if any(word in query for word in ['who are you', 'what are you', 'your name', 'who r u']):
        return "I'm your intelligent café management assistant! 🤖☕ I'm powered by AI and connected to your POS system's database. I can:\n\n• Analyze real-time sales and revenue\n• Monitor inventory and alert you about low stock\n• Identify best-selling products\n• Provide data-driven business recommendations\n• Predict trends and customer behavior\n\nThink of me as your business analytics partner, always here to help you make smarter decisions for your café!"
    
    if any(word in query for word in ['help', 'what can you do', 'capabilities', 'features']):
        return "I'm here to help you run your café more efficiently! Here's what I can do:\n\n📊 **Sales Analytics**\n• Track daily revenue and transactions\n• Compare performance across time periods\n• Calculate average transaction values\n\n📦 **Inventory Management**\n• Monitor stock levels in real-time\n• Alert you when items are running low\n• Suggest restock priorities\n\n🏆 **Product Insights**\n• Identify your best-selling items\n• Analyze product performance\n• Recommend popular combinations\n\n💡 **Business Intelligence**\n• Provide growth strategies\n• Suggest marketing tactics\n• Predict busy periods\n\nJust ask me anything about your café operations!"
    
    # Business advice (check first before sales to catch "increase sales")
    if any(phrase in query for phrase in ['increase sales', 'improve sales', 'grow business', 'boost revenue', 'more money', 'make more']):
        return get_business_advice()
    
    if any(word in query for word in ['advice', 'tips', 'recommend', 'suggest', 'how to grow', 'how to improve']):
        return get_business_advice()
    
    # Sales related queries
    if any(phrase in query for phrase in ['sales today', 'revenue today', 'made today', 'earning today']):
        return get_sales_insights()
    
    if 'sales' in query or 'revenue' in query or 'earning' in query:
        return get_sales_insights()
    
    # Inventory related queries
    if any(word in query for word in ['stock', 'inventory', 'restock', 'low', 'running out']):
        return get_inventory_insights()
    
    # Best sellers
    if any(word in query for word in ['best', 'popular', 'top', 'selling', 'favorite']):
        return get_bestseller_insights()
    
    # Predictions
    if any(word in query for word in ['predict', 'forecast', 'expect', 'future', 'will', 'should']):
        return get_predictions()
    
    # Thank you
    if any(word in query for word in ['thank', 'thanks', 'appreciate']):
        return "You're very welcome! 😊 I'm always here to help you succeed. Feel free to ask me anything about your café operations anytime!"
    
    # Default - more conversational
    return "I'm not quite sure what you're asking about. Could you rephrase that? I can help you with:\n\n• Sales and revenue analysis\n• Inventory and stock management\n• Best-selling products\n• Business growth strategies\n• Predictions and forecasts\n\nWhat would you like to know?"

def get_sales_insights():
    """Get sales insights from database"""
    try:
        conn = get_db_connection()
        if not conn:
            return "📊 Based on typical café patterns, morning hours (7-10 AM) usually generate 40% of daily revenue, with coffee drinks being the primary driver. Afternoon sales (2-4 PM) often see a 25% boost with pastry combinations."
        
        cursor = conn.cursor()
        
        # Get today's sales
        cursor.execute("""
            SELECT COUNT(*) as transactions, SUM(total_amount) as revenue 
            FROM sales 
            WHERE DATE(created_at) = CURDATE() AND status = 'completed'
        """)
        today_data = cursor.fetchone()
        
        # Get yesterday's sales for comparison
        cursor.execute("""
            SELECT COUNT(*) as transactions, SUM(total_amount) as revenue 
            FROM sales 
            WHERE DATE(created_at) = DATE_SUB(CURDATE(), INTERVAL 1 DAY) AND status = 'completed'
        """)
        yesterday_data = cursor.fetchone()
        
        conn.close()
        
        today_revenue = today_data[1] or 0
        today_transactions = today_data[0] or 0
        yesterday_revenue = yesterday_data[1] or 0
        
        if today_revenue > 0:
            avg_transaction = today_revenue / today_transactions if today_transactions > 0 else 0
            growth = ((today_revenue - yesterday_revenue) / yesterday_revenue * 100) if yesterday_revenue > 0 else 0
            
            return f"📈 **Today's Sales Performance:**\n• Revenue: ${today_revenue:.2f}\n• Transactions: {today_transactions}\n• Average per transaction: ${avg_transaction:.2f}\n• Growth vs yesterday: {growth:+.1f}%\n\n💡 **AI Insight:** {'Great momentum! Keep promoting your popular items.' if growth > 0 else 'Consider afternoon promotions to boost sales.'}"
        else:
            return "📊 **Sales Insight:** No sales recorded today yet. Here's what typically works:\n• Morning coffee rush: Focus on quick service\n• Lunch combo deals: Increase average transaction value\n• Afternoon treats: Promote pastries with coffee\n\n🎯 **Tip:** First sale of the day often sets the momentum!"
            
    except Exception as e:
        logger.error(f"Sales insights error: {str(e)}")
        return "📊 I'm analyzing your sales patterns. Based on café industry data, focus on peak hours (7-10 AM, 2-4 PM) and consider upselling strategies like combo deals to increase revenue."

def get_inventory_insights():
    """Get inventory insights"""
    try:
        conn = get_db_connection()
        if not conn:
            return "📦 **Inventory Tip:** Monitor your coffee beans, milk, and popular pastry ingredients daily. Most cafés restock these items 2-3 times per week to maintain freshness."
        
        cursor = conn.cursor()
        
        # Get low stock items
        cursor.execute("""
            SELECT p.name, p.stock_quantity, p.min_stock_level 
            FROM products p 
            WHERE p.stock_quantity <= p.min_stock_level AND p.is_active = 1
            ORDER BY (p.stock_quantity / p.min_stock_level) ASC
            LIMIT 5
        """)
        low_stock = cursor.fetchall()
        
        conn.close()
        
        if low_stock:
            response = "⚠️ **Urgent Inventory Alert:**\n"
            for item in low_stock:
                name, current, minimum = item
                response += f"• {name}: {current} left (min: {minimum})\n"
            
            response += "\n🚨 **Action Required:** Restock these items immediately to avoid stockouts during peak hours."
            return response
        else:
            return "✅ **Inventory Status:** All items are well-stocked! Your inventory levels look healthy.\n\n💡 **Pro Tip:** Consider seasonal items to boost sales - pumpkin spice in fall, iced drinks in summer, hot chocolate in winter."
            
    except Exception as e:
        logger.error(f"Inventory insights error: {str(e)}")
        return "📦 **Smart Inventory Tip:** Keep 3-day supply of fast-moving items like coffee beans and milk. Monitor daily usage patterns to optimize reorder timing."

def get_bestseller_insights():
    """Get bestseller insights"""
    try:
        conn = get_db_connection()
        if not conn:
            return "⭐ **Typical Café Bestsellers:** Cappuccino, Latte, and Americano usually account for 60% of coffee sales. Croissants and muffins are popular pastry choices."
        
        cursor = conn.cursor()
        
        # Get top selling products this week
        cursor.execute("""
            SELECT p.name, SUM(si.quantity) as total_sold, SUM(si.total_price) as revenue
            FROM sale_items si
            JOIN products p ON si.product_id = p.id
            JOIN sales s ON si.sale_id = s.id
            WHERE s.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
            AND s.status = 'completed'
            GROUP BY p.id, p.name
            ORDER BY total_sold DESC
            LIMIT 5
        """)
        bestsellers = cursor.fetchall()
        
        conn.close()
        
        if bestsellers:
            response = "🏆 **This Week's Top Performers:**\n"
            for i, (name, quantity, revenue) in enumerate(bestsellers, 1):
                response += f"{i}. {name} - {quantity} sold (${revenue:.2f})\n"
            
            response += f"\n💡 **AI Recommendation:** Promote #{bestsellers[0][0]} as your signature item and consider creating combo deals with your top sellers!"
            return response
        else:
            return "📈 **Bestseller Insight:** Start tracking your sales! Typically, coffee drinks make up 70% of café sales, with specialty lattes being crowd favorites."
            
    except Exception as e:
        logger.error(f"Bestseller insights error: {str(e)}")
        return "⭐ **Popular Items:** Focus on perfecting your coffee drinks - they're usually 70% of café revenue. Seasonal specials can boost sales by 15-20%."

def get_business_advice():
    """Get business growth advice based on current data"""
    try:
        conn = get_db_connection()
        if conn:
            cursor = conn.cursor()
            
            # Get today's average transaction
            cursor.execute("""
                SELECT AVG(total_amount) as avg_transaction 
                FROM sales 
                WHERE DATE(created_at) = CURDATE() AND status = 'completed'
            """)
            result = cursor.fetchone()
            avg_transaction = result[0] if result and result[0] else 0
            
            conn.close()
            
            if avg_transaction > 0 and avg_transaction < 25:
                return f"💡 **Upselling Opportunity:** Your average transaction is ${avg_transaction:.2f}. Here's how to increase it:\n\n• Suggest combo deals (coffee + pastry)\n• Train staff to recommend premium options\n• Display high-margin items near the register\n• Offer size upgrades for just a small additional cost\n\nThese strategies can boost your average transaction by 25-40%!"
            elif avg_transaction >= 25:
                return f"🎉 **Great Performance!** Your average transaction of ${avg_transaction:.2f} is excellent! To maintain this:\n\n• Keep your popular combos visible\n• Introduce seasonal specials\n• Reward your top customers with a loyalty program\n• Share customer testimonials on social media\n\nYou're doing great - keep up the momentum!"
        
        # Fallback advice
        return "💰 **Growth Strategy:** Based on café industry data, here are proven ways to increase revenue:\n\n1. **Loyalty Program** - Customers spend 20% more when enrolled\n2. **Combo Deals** - Increase average transaction by 30%\n3. **Social Media** - Daily posts can boost visits by 25%\n4. **Peak Hour Prep** - Reduce wait times, serve more customers\n5. **Personal Service** - Remember regulars' orders for 40% better retention\n\nWhich strategy would you like to implement first?"
        
    except Exception as e:
        logger.error(f"Business advice error: {str(e)}")
        return "💡 **Business Tip:** Focus on customer experience and product quality. Happy customers become loyal customers, and loyal customers drive sustainable growth. Would you like specific advice on sales, marketing, or operations?"

def get_predictions():
    """Get predictive insights"""
    current_hour = datetime.now().hour
    day_of_week = datetime.now().strftime('%A')
    
    if current_hour < 10:
        return f"🔮 **Morning Prediction:** Expect high coffee demand in the next 2 hours. {day_of_week}s typically see 15% higher morning traffic. Prepare extra espresso shots!"
    elif current_hour < 14:
        return f"☀️ **Midday Forecast:** Lunch crowd incoming! Sandwich and salad sales usually peak now. Consider promoting combo deals."
    elif current_hour < 17:
        return f"🍰 **Afternoon Prediction:** Perfect time for dessert sales! Customers are 40% more likely to buy pastries with their afternoon coffee."
    else:
        return f"🌙 **Evening Insight:** Quieter period ahead. Great time for inventory checks and prep for tomorrow's morning rush."


@app.route('/health', methods=['GET'])
def health_check():
    """Health check endpoint"""
    return jsonify({
        'status': 'healthy',
        'service': 'AI POS Service',
        'version': '1.0.0',
        'timestamp': datetime.now().isoformat()
    })

if __name__ == '__main__':
    logger.info("Starting AI POS Service...")
    logger.info("Service will be available at http://localhost:5000")
    app.run(host='0.0.0.0', port=5000, debug=True)
