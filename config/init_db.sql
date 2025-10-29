-- PSX Dashboard Database Schema
-- Compatible with both MySQL and PostgreSQL

-- Watchlist table
CREATE TABLE IF NOT EXISTS watchlist (
    id SERIAL PRIMARY KEY,
    symbol VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(255),
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Settings table
CREATE TABLE IF NOT EXISTS settings (
    id SERIAL PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value TEXT NOT NULL,
    updated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Signal history table
CREATE TABLE IF NOT EXISTS signal_history (
    id SERIAL PRIMARY KEY,
    symbol VARCHAR(20) NOT NULL,
    signal_type VARCHAR(10) NOT NULL,
    signal_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    renko_boxes INT,
    rsi_value DECIMAL(10, 2),
    macd_value DECIMAL(10, 2),
    price DECIMAL(10, 2),
    notes TEXT
);

-- Indicator cache table
CREATE TABLE IF NOT EXISTS indicator_cache (
    id SERIAL PRIMARY KEY,
    symbol VARCHAR(20) NOT NULL,
    timeframe VARCHAR(20) NOT NULL,
    indicator_type VARCHAR(20) NOT NULL,
    indicator_data TEXT,
    calculated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(symbol, timeframe, indicator_type)
);

-- Insert default settings
INSERT INTO settings (setting_key, setting_value) VALUES
    ('renko_percentage', '2'),
    ('renko_source', 'close'),
    ('macd_fast_length', '9'),
    ('macd_slow_length', '21'),
    ('macd_signal_smoothing', '5'),
    ('macd_type', 'EMA'),
    ('rsi_length', '14'),
    ('rsi_smoothing_type', 'EMA'),
    ('rsi_smoothing_period', '21')
ON CONFLICT (setting_key) DO NOTHING;

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_signal_history_symbol ON signal_history(symbol);
CREATE INDEX IF NOT EXISTS idx_signal_history_date ON signal_history(signal_date);
CREATE INDEX IF NOT EXISTS idx_indicator_cache_symbol ON indicator_cache(symbol, timeframe);