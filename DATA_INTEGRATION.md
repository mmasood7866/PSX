# PSX Data Integration Guide

## Overview
This dashboard currently uses demo data for demonstration purposes. To use real PSX (Pakistan Stock Exchange) market data, you need to integrate with a data provider.

## Integration Options

### Option 1: JSON File-Based Data (Simplest)
Store historical price data in JSON files in the `data/` directory.

**File Structure:**
```
data/
  ├── OGDC.json
  ├── PPL.json
  ├── HBL.json
  └── ...
```

**JSON Format:**
```json
{
  "daily": [
    {
      "timestamp": 1698537600,
      "open": 120.50,
      "high": 122.30,
      "low": 119.80,
      "close": 121.75,
      "volume": 2500000
    },
    ...
  ]
}
```

The `DataProvider::fetchPriceDataFromSource()` method will automatically load these files if they exist.

### Option 2: Database Integration
Store price data in PostgreSQL/MySQL database.

**Create Table:**
```sql
CREATE TABLE price_data (
    id SERIAL PRIMARY KEY,
    symbol VARCHAR(20) NOT NULL,
    timestamp BIGINT NOT NULL,
    open DECIMAL(10, 2),
    high DECIMAL(10, 2),
    low DECIMAL(10, 2),
    close DECIMAL(10, 2),
    volume BIGINT,
    UNIQUE(symbol, timestamp)
);

CREATE INDEX idx_price_symbol_time ON price_data(symbol, timestamp DESC);
```

**Modify DataProvider.php:**
```php
private static function fetchPriceDataFromSource($symbol, $timeframe, $limit) {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("
        SELECT timestamp, open, high, low, close, volume 
        FROM price_data 
        WHERE symbol = :symbol 
        ORDER BY timestamp DESC 
        LIMIT :limit
    ");
    $stmt->execute([':symbol' => $symbol, ':limit' => $limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
```

### Option 3: PSX/TradingView API Integration
Fetch real-time data from external APIs.

**Popular Data Providers for PSX:**
1. **PSX Official API** (if available)
2. **Alpha Vantage** (International stocks, may not have PSX)
3. **Yahoo Finance** (Free tier available)
4. **TradingView** (Paid API access)
5. **PSX.com.pk** (Web scraping - check terms of service)

**Example: Yahoo Finance Integration**
```php
private static function fetchPriceDataFromSource($symbol, $timeframe, $limit) {
    $url = "https://query1.finance.yahoo.com/v8/finance/chart/{$symbol}.KA?interval=1d&range=1y";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    
    // Parse and format the response
    $prices = [];
    if (isset($data['chart']['result'][0])) {
        $result = $data['chart']['result'][0];
        $timestamps = $result['timestamp'];
        $quotes = $result['indicators']['quote'][0];
        
        for ($i = 0; $i < count($timestamps); $i++) {
            $prices[] = [
                'timestamp' => $timestamps[$i],
                'open' => $quotes['open'][$i],
                'high' => $quotes['high'][$i],
                'low' => $quotes['low'][$i],
                'close' => $quotes['close'][$i],
                'volume' => $quotes['volume'][$i]
            ];
        }
    }
    
    return $prices;
}
```

### Option 4: WebSocket/Real-time Data
For live streaming data, implement WebSocket connections.

**Modify analyze.php to support real-time updates:**
```php
// Add caching with short TTL for real-time data
$cacheKey = "analysis_{$symbol}_" . floor(time() / 60); // 1-minute cache
```

## Current Demo Data Generator

The current implementation uses `DataProvider::generateRealisticDemoData()` which:
- Creates realistic price movements with trends and volatility
- Simulates 200 days of historical data
- Uses stock-specific base prices for OGDC, PPL, HBL, LUCK, PSO
- Applies 2% volatility and trend changes every 20 periods

## Replacing Demo Data

### Step 1: Choose Your Integration Method
Select one of the options above based on your needs:
- **JSON files**: Quick testing with historical data
- **Database**: Best for large datasets and custom data sources
- **API**: Real-time/near-real-time data from providers
- **WebSocket**: Live streaming data

### Step 2: Modify DataProvider.php
Edit `classes/DataProvider.php` and update `fetchPriceDataFromSource()` with your implementation.

### Step 3: Test with One Stock
1. Integrate data for one stock (e.g., OGDC)
2. Test all indicators work correctly
3. Verify buy/sell signals are generated properly

### Step 4: Scale to All Stocks
Once working for one stock, apply to your entire watchlist.

## Data Requirements

For accurate indicator calculation, you need:

**Minimum Data Points:**
- **RSI (14)**: At least 15 data points
- **EMA (21)**: At least 21 data points  
- **MACD (9/21/5)**: At least 26 data points
- **Recommended**: 200+ data points for accuracy

**Data Fields:**
- `timestamp`: Unix timestamp or date
- `close`: Closing price (required for indicators)
- `open`, `high`, `low`: Optional but recommended
- `volume`: Optional

## Timeframe Aggregation

The dashboard supports three timeframes:
- **Daily**: Direct from data source
- **Weekly**: Aggregated from daily (last close of each week)
- **Monthly**: Aggregated from daily (last close of each month)

The `DataProvider::aggregateToWeekly()` and `aggregateToMonthly()` methods handle this automatically.

## Caching

Price data is cached using APCu (in-memory cache):
- Cache duration: 5 minutes (300 seconds)
- Cache key: `{symbol}_{timeframe}`
- Automatically invalidates after timeout

**To disable caching** (for testing):
```php
// In DataProvider::getPriceData(), comment out:
// apcu_store($cacheKey, $priceData, 300);
```

## TradingView Chart Integration

The TradingView widget is configured in `public/js/app.js`:
```javascript
"symbol": `PSX:${symbol}`
```

For PSX stocks, TradingView uses the format `PSX:SYMBOL` (e.g., `PSX:OGDC`).

If TradingView doesn't support your exchange, you can:
1. Use a different charting library (Chart.js, Highcharts, etc.)
2. Embed custom Renko charts using the calculated data
3. Use TradingView's custom data feed feature (advanced)

## Security Considerations

When integrating external APIs:
1. **Never expose API keys** in frontend code
2. Use environment variables for credentials
3. Implement rate limiting to avoid API quota issues
4. Validate and sanitize all external data
5. Use HTTPS for all API requests
6. Implement proper error handling

## Testing

After integration, test:
1. Data fetches correctly for all symbols
2. Indicators calculate accurately
3. Signals generate based on real patterns
4. Weekly/monthly timeframes aggregate properly
5. Performance is acceptable (caching helps)

## Support

For assistance with data integration:
1. Check the data provider's documentation
2. Verify API endpoints and authentication
3. Test with curl/Postman before coding
4. Use error logging to debug issues

## Next Steps

1. Choose your data integration method
2. Set up API credentials (if using external API)
3. Modify `DataProvider.php` accordingly
4. Test thoroughly with real data
5. Monitor for data quality and accuracy