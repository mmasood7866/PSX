# PSX Dashboard

A professional trading dashboard for Pakistan Stock Exchange (PSX) featuring Renko charts, MACD, and RSI technical indicators with automated buy/sell signal generation.

## Features

- 📊 **TradingView Integration** - Professional charting with live indicators
- 📈 **Renko Charts** - 2% PercentageLTP box sizing for clear trend visualization
- 🎯 **MACD Analysis** - Fast 9, Slow 21, Signal 5 (EMA-based)
- 📉 **RSI Indicators** - Length 14 with EMA 21 smoothing
- ⚡ **Automated Signals** - Buy/sell signals based on Renko + crossover patterns
- 🎨 **User-Friendly Interface** - Clean, responsive dashboard design
- ⚙️ **Configurable Settings** - Customize all indicator parameters
- 💾 **Watchlist Management** - Add/remove stocks easily
- 📅 **Multi-Timeframe** - Daily, weekly, and monthly Renko analysis

## Trading Signals

### Buy Signals
- ✅ Two green Renko boxes + RSI bullish crossover
- ✅ Two green Renko boxes + MACD bullish crossover

### Sell Signals
- ❌ Two red Renko boxes + RSI bearish crossover
- ❌ Two red Renko boxes + MACD bearish crossover

## Quick Start

### On Replit
1. Click the "Run" button
2. Dashboard opens automatically at port 5000
3. Add stocks to your watchlist
4. Click on a stock to view analysis

### On XAMPP
1. Copy project to `htdocs/psx-dashboard`
2. Import `config/init_db.sql` in phpMyAdmin
3. Start Apache and MySQL services
4. Visit `http://localhost/psx-dashboard/public/`

## Configuration

Click the **Settings** button to customize:

- **Renko Percentage**: Box size (default: 2%)
- **MACD Fast Length**: Fast EMA period (default: 9)
- **MACD Slow Length**: Slow EMA period (default: 21)
- **MACD Signal**: Signal smoothing (default: 5)
- **RSI Length**: RSI period (default: 14)
- **RSI Smoothing**: EMA smoothing period (default: 21)

## Technology Stack

- **Backend**: PHP 8.4
- **Database**: PostgreSQL / MySQL
- **Frontend**: JavaScript, HTML5, CSS3
- **Charts**: TradingView Widgets
- **Architecture**: MVC-inspired structure

## API Endpoints

- `GET /api/watchlist.php` - Get all stocks
- `POST /api/watchlist.php` - Add stock
- `DELETE /api/watchlist.php` - Remove stock
- `GET /api/settings.php` - Get settings
- `POST /api/settings.php` - Update settings
- `GET /api/analyze.php?symbol=OGDC` - Analyze stock
- `GET /api/signals.php` - Get signal history

## Database Schema

- **watchlist** - Stock symbols and names
- **settings** - Indicator configurations
- **signal_history** - Trading signal records
- **indicator_cache** - Cached calculations

## Sample Stocks

The dashboard comes pre-loaded with:
- OGDC - Oil & Gas Development Company
- PPL - Pakistan Petroleum Limited
- HBL - Habib Bank Limited
- LUCK - Lucky Cement Limited
- PSO - Pakistan State Oil Company

## License

This project is open source and available for educational and personal use.

## Support

For issues or questions, please refer to the project documentation in `replit.md`.