# PSX Dashboard - Pakistan Stock Exchange Trading Dashboard

## Overview
A comprehensive PHP-based dashboard for analyzing Pakistan Stock Exchange (PSX) stocks using Renko charts with MACD and RSI technical indicators. The dashboard provides automated buy/sell signal generation based on specific trading rules combining Renko patterns with indicator crossovers.

## Current State
The dashboard is fully functional with:
- **TradingView Integration**: Live charts with MACD and RSI overlays
- **Technical Indicators**: Renko, MACD (9/21/5 EMA), RSI (14 with EMA 21 smoothing)
- **Signal Generation**: Automated buy/sell signals based on 2 Renko boxes + crossovers
- **Watchlist Management**: Add/remove stocks dynamically
- **Configurable Settings**: Adjust all indicator parameters
- **Multi-timeframe Analysis**: Daily, weekly, and monthly Renko status
- **PostgreSQL Database**: Stores watchlist, settings, and signal history

## Recent Changes
**October 29, 2025**
- Initial dashboard implementation
- Created database schema with watchlist, settings, signal_history, and indicator_cache tables
- Implemented TechnicalIndicators class with EMA, MACD, RSI, and Renko calculations
- Built SignalGenerator class for automated signal detection
- Created responsive dashboard UI with TradingView widget integration
- Added API endpoints for watchlist, settings, and stock analysis
- Configured PHP 8.4 with PostgreSQL database
- Added sample stocks (OGDC, PPL, HBL, LUCK, PSO) for demonstration

## User Preferences
- **Database**: Uses Replit's PostgreSQL (compatible with XAMPP MySQL with minimal changes)
- **TradingView**: Used as the charting backend per user requirements
- **Renko Settings**: 2% PercentageLTP box size, Close source
- **MACD Settings**: Fast 9, Slow 21, Signal 5, EMA-based
- **RSI Settings**: Length 14, EMA 21 smoothing

## Project Architecture

### Directory Structure
```
.
├── config/
│   ├── database.php          # Database connection handler (PostgreSQL/MySQL)
│   └── init_db.sql           # Database schema
├── classes/
│   ├── TechnicalIndicators.php  # EMA, MACD, RSI, Renko calculations
│   └── SignalGenerator.php      # Buy/sell signal generation logic
├── public/
│   ├── index.php             # Main dashboard interface
│   ├── css/
│   │   └── style.css         # Responsive dashboard styles
│   ├── js/
│   │   └── app.js            # Frontend logic & TradingView integration
│   └── api/
│       ├── watchlist.php     # Watchlist CRUD operations
│       ├── settings.php      # Settings management
│       ├── analyze.php       # Stock analysis endpoint
│       └── signals.php       # Signal history retrieval
└── replit.md                 # This file
```

### Key Components

**TechnicalIndicators Class**
- `calculateEMA()`: Exponential Moving Average calculation
- `calculateMACD()`: MACD line, signal line, and histogram
- `calculateRSI()`: Relative Strength Index
- `smoothRSI()`: EMA smoothing for RSI
- `calculateRenkoBoxes()`: Renko box generation with percentage-based sizing
- `detectCrossover()`: RSI crossover detection (above/below 50)
- `detectMACDCrossover()`: MACD/Signal line crossover detection

**SignalGenerator Class**
- `generateSignals()`: Automated buy/sell signal generation
  - **BUY**: 2 green Renko boxes + RSI bullish crossover
  - **BUY**: 2 green Renko boxes + MACD bullish crossover
  - **SELL**: 2 red Renko boxes + RSI bearish crossover
  - **SELL**: 2 red Renko boxes + MACD bearish crossover
- `analyzeStock()`: Complete stock analysis with all indicators

**Database Schema**
- **watchlist**: User's stock list (symbol, name, added_date)
- **settings**: Configurable indicator parameters
- **signal_history**: Historical buy/sell signals
- **indicator_cache**: Cached calculations for performance

## Features

### 1. Stock Watchlist
- Add PSX stocks with symbol and company name
- Remove stocks from watchlist
- Click to analyze selected stock

### 2. TradingView Charts
- Live charting with MACD and RSI indicators
- Pakistan Stock Exchange symbol support
- Interactive chart controls

### 3. Renko Analysis
- Daily, weekly, and monthly Renko status
- Green/red box visualization
- 2% PercentageLTP box sizing

### 4. RSI Indicators
- Current RSI value display
- Above/below 50 status
- Bullish/bearish crossover detection
- EMA 21 smoothing

### 5. MACD Indicators
- Histogram color (green/red) display
- Bullish/bearish crossover detection
- Fast 9, Slow 21, Signal 5 (EMA-based)

### 6. Buy/Sell Signals
- Prominent signal display
- Signal reasoning explanation
- Automated detection based on trading rules

### 7. Settings Panel
- Adjust Renko percentage
- Configure MACD parameters
- Modify RSI settings
- Save and apply changes

## Technology Stack
- **Backend**: PHP 8.4
- **Database**: PostgreSQL (Replit) / MySQL (XAMPP compatible)
- **Frontend**: Vanilla JavaScript, HTML5, CSS3
- **Charting**: TradingView Widgets
- **Server**: PHP Built-in Development Server

## API Endpoints

### GET /api/watchlist.php
Returns all stocks in the watchlist

### POST /api/watchlist.php
Add a stock to watchlist
```json
{"symbol": "OGDC", "name": "Oil & Gas Development Company"}
```

### DELETE /api/watchlist.php
Remove a stock from watchlist
```json
{"id": 1}
```

### GET /api/settings.php
Returns all indicator settings

### POST /api/settings.php
Update indicator settings
```json
{
  "renko_percentage": "2",
  "macd_fast_length": "9",
  "macd_slow_length": "21",
  "macd_signal_smoothing": "5",
  "rsi_length": "14",
  "rsi_smoothing_period": "21"
}
```

### GET /api/analyze.php?symbol=OGDC
Analyzes a stock and returns:
- Renko boxes and status (daily/weekly/monthly)
- RSI values and crossovers
- MACD values and crossovers
- Generated buy/sell signals

### GET /api/signals.php?limit=50&symbol=OGDC
Returns signal history

## Trading Logic

### Buy Signals
1. Two consecutive green Renko boxes + RSI bullish crossover (crosses above 50)
2. Two consecutive green Renko boxes + MACD bullish crossover (MACD crosses above signal)

### Sell Signals
1. Two consecutive red Renko boxes + RSI bearish crossover (crosses below 50)
2. Two consecutive red Renko boxes + MACD bearish crossover (MACD crosses below signal)

## Usage Notes

### For Replit Environment
- Database uses PostgreSQL automatically via DATABASE_URL
- Server runs on port 5000
- All dependencies are pre-configured

### For XAMPP Environment
- Database defaults to MySQL (localhost, psx_dashboard)
- Import `config/init_db.sql` into phpMyAdmin
- Update database credentials in `config/database.php` if needed
- Place project in htdocs folder
- Access via http://localhost/psx-dashboard/public/

## Future Enhancements
- Real-time price updates with WebSocket integration
- Historical signal tracking and performance analytics
- Alert notifications (email/SMS) for signals
- Detailed stock analysis pages with multiple timeframes
- Data export functionality (CSV/PDF)
- Multiple chart layout support
- Advanced filtering and sorting options
- Backtesting capabilities

## Notes
- Sample price data is generated for demonstration
- Connect to real PSX data API for production use
- Signal history is automatically saved to database
- TradingView widgets require internet connection
- All calculations follow traditional technical analysis formulas