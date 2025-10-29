<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSX Dashboard - Renko Trading Analysis</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>📈 PSX Dashboard</h1>
            <p>Real-time Renko, MACD & RSI Analysis for Pakistan Stock Exchange</p>
        </div>
    </header>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin: 20px 0;">
            <h2>Dashboard</h2>
            <button id="settingsBtn" class="btn btn-primary">⚙️ Settings</button>
        </div>

        <div class="dashboard-grid">
            <div class="card" style="grid-column: span 1;">
                <div class="card-header">
                    <h3 class="card-title">Watchlist</h3>
                    <button id="addStockBtn" class="btn btn-success btn-sm">+ Add Stock</button>
                </div>
                <div id="watchlistItems"></div>
            </div>

            <div style="grid-column: span 2;">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">TradingView Chart</h3>
                    </div>
                    <div id="tradingviewChart" class="chart-container"></div>
                </div>

                <div id="analysisContent" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div class="card">
                        <p style="text-align: center; opacity: 0.6;">Select a stock from the watchlist to view analysis</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="addStockModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                Add Stock to Watchlist
            </div>
            <form id="addStockForm">
                <div class="form-group">
                    <label for="stockSymbol">Stock Symbol</label>
                    <input type="text" id="stockSymbol" placeholder="e.g., OGDC, PPL, HBL" required>
                </div>
                <div class="form-group">
                    <label for="stockName">Company Name</label>
                    <input type="text" id="stockName" placeholder="e.g., Oil & Gas Development Company" required>
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                    <button type="button" id="closeModal" class="btn btn-danger">Cancel</button>
                    <button type="submit" class="btn btn-success">Add Stock</button>
                </div>
            </form>
        </div>
    </div>

    <div id="settingsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                Indicator Settings
            </div>
            <form id="settingsForm">
                <h4 style="margin-top: 15px; color: #2c3e50;">Renko Settings</h4>
                <div class="settings-grid">
                    <div class="form-group">
                        <label for="renko_percentage">Percentage (%)</label>
                        <input type="number" id="renko_percentage" step="0.1" min="0.1" required>
                    </div>
                </div>

                <h4 style="margin-top: 20px; color: #2c3e50;">MACD Settings</h4>
                <div class="settings-grid">
                    <div class="form-group">
                        <label for="macd_fast_length">Fast Length</label>
                        <input type="number" id="macd_fast_length" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="macd_slow_length">Slow Length</label>
                        <input type="number" id="macd_slow_length" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="macd_signal_smoothing">Signal Smoothing</label>
                        <input type="number" id="macd_signal_smoothing" min="1" required>
                    </div>
                </div>

                <h4 style="margin-top: 20px; color: #2c3e50;">RSI Settings</h4>
                <div class="settings-grid">
                    <div class="form-group">
                        <label for="rsi_length">RSI Length</label>
                        <input type="number" id="rsi_length" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="rsi_smoothing_period">Smoothing Period (EMA)</label>
                        <input type="number" id="rsi_smoothing_period" min="1" required>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                    <button type="button" id="closeSettingsModal" class="btn btn-danger">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Settings</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://s3.tradingview.com/tv.js"></script>
    <script src="js/app.js"></script>
</body>
</html>