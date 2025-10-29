let currentSymbol = null;
let settings = {};

document.addEventListener('DOMContentLoaded', function() {
    loadSettings();
    loadWatchlist();
    
    document.getElementById('addStockBtn').addEventListener('click', () => {
        document.getElementById('addStockModal').classList.add('active');
    });
    
    document.getElementById('closeModal').addEventListener('click', () => {
        document.getElementById('addStockModal').classList.remove('active');
    });
    
    document.getElementById('settingsBtn').addEventListener('click', () => {
        document.getElementById('settingsModal').classList.add('active');
        populateSettings();
    });
    
    document.getElementById('closeSettingsModal').addEventListener('click', () => {
        document.getElementById('settingsModal').classList.remove('active');
    });
    
    document.getElementById('addStockForm').addEventListener('submit', addStock);
    document.getElementById('settingsForm').addEventListener('submit', saveSettings);
});

async function loadSettings() {
    try {
        const response = await fetch('api/settings.php');
        const result = await response.json();
        if (result.success) {
            settings = result.data;
        }
    } catch (error) {
        console.error('Error loading settings:', error);
    }
}

async function loadWatchlist() {
    try {
        const response = await fetch('api/watchlist.php');
        const result = await response.json();
        
        if (result.success) {
            const watchlistContainer = document.getElementById('watchlistItems');
            watchlistContainer.innerHTML = '';
            
            if (result.data.length === 0) {
                watchlistContainer.innerHTML = '<p style="text-align: center; opacity: 0.6;">No stocks in watchlist. Add some to get started!</p>';
            } else {
                result.data.forEach(stock => {
                    const item = createWatchlistItem(stock);
                    watchlistContainer.appendChild(item);
                });
                
                if (!currentSymbol && result.data.length > 0) {
                    selectStock(result.data[0].symbol);
                }
            }
        }
    } catch (error) {
        console.error('Error loading watchlist:', error);
    }
}

function createWatchlistItem(stock) {
    const div = document.createElement('div');
    div.className = 'watchlist-item';
    div.innerHTML = `
        <div>
            <div class="stock-symbol">${stock.symbol}</div>
            <div class="stock-name">${stock.name}</div>
        </div>
        <button class="btn btn-danger btn-sm" onclick="removeStock(${stock.id}, event)">Remove</button>
    `;
    
    div.addEventListener('click', (e) => {
        if (!e.target.classList.contains('btn')) {
            selectStock(stock.symbol, e.target);
        }
    });
    
    return div;
}

function selectStock(symbol, element = null) {
    currentSymbol = symbol;
    
    document.querySelectorAll('.watchlist-item').forEach(item => {
        item.classList.remove('active');
    });
    
    if (element) {
        element.closest('.watchlist-item')?.classList.add('active');
    } else {
        const items = document.querySelectorAll('.watchlist-item');
        items.forEach(item => {
            if (item.querySelector('.stock-symbol')?.textContent === symbol) {
                item.classList.add('active');
            }
        });
    }
    
    analyzeStock(symbol);
    loadTradingViewChart(symbol);
}

async function analyzeStock(symbol) {
    document.getElementById('analysisContent').innerHTML = '<div class="loading"><div class="spinner"></div><p>Analyzing ' + symbol + '...</p></div>';
    
    try {
        const response = await fetch(`api/analyze.php?symbol=${symbol}`);
        const result = await response.json();
        
        if (result.success) {
            displayAnalysis(result.data);
        }
    } catch (error) {
        console.error('Error analyzing stock:', error);
        document.getElementById('analysisContent').innerHTML = '<p style="color: red;">Error analyzing stock</p>';
    }
}

function displayAnalysis(data) {
    const container = document.getElementById('analysisContent');
    
    const renkoDaily = data.timeframes.daily;
    const renkoWeekly = data.timeframes.weekly;
    const renkoMonthly = data.timeframes.monthly;
    
    const rsiStatus = data.rsi.status;
    const rsiValue = data.rsi.latest.toFixed(2);
    const rsiCrossover = data.rsi.crossovers.length > 0 ? data.rsi.crossovers[data.rsi.crossovers.length - 1] : null;
    
    const macdStatus = data.macd.status;
    const macdValue = data.macd.latest_histogram.toFixed(4);
    const macdCrossover = data.macd.crossovers.length > 0 ? data.macd.crossovers[data.macd.crossovers.length - 1] : null;
    
    let html = `
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Renko Status</h3>
            </div>
            <div class="timeframe-grid">
                <div class="timeframe-box indicator-${renkoDaily?.type || 'neutral'}">
                    <div class="timeframe-label">Daily</div>
                    <div class="timeframe-status">${renkoDaily?.type === 'green' ? '🟢 Green' : renkoDaily?.type === 'red' ? '🔴 Red' : '⚪ Neutral'}</div>
                </div>
                <div class="timeframe-box indicator-${renkoWeekly?.type || 'neutral'}">
                    <div class="timeframe-label">Weekly</div>
                    <div class="timeframe-status">${renkoWeekly?.type === 'green' ? '🟢 Green' : '🔴 Red'}</div>
                </div>
                <div class="timeframe-box indicator-${renkoMonthly?.type || 'neutral'}">
                    <div class="timeframe-label">Monthly</div>
                    <div class="timeframe-status">${renkoMonthly?.type === 'green' ? '🟢 Green' : '🔴 Red'}</div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">RSI Analysis</h3>
            </div>
            <div class="indicator-box indicator-${rsiStatus === 'above_50' ? 'green' : 'red'}">
                <div class="indicator-label">RSI Value</div>
                <div class="indicator-value">${rsiValue}</div>
                <div style="margin-top: 8px; font-size: 0.9rem;">${rsiStatus === 'above_50' ? 'Above 50' : 'Below 50'}</div>
            </div>
            ${rsiCrossover ? `
                <div class="indicator-box indicator-${rsiCrossover.type === 'bullish' ? 'green' : 'red'}">
                    <div class="indicator-label">Latest Crossover</div>
                    <div class="indicator-value">${rsiCrossover.type === 'bullish' ? '🟢 Bullish' : '🔴 Bearish'}</div>
                </div>
            ` : '<p style="text-align: center; opacity: 0.6;">No recent crossover</p>'}
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">MACD Analysis</h3>
            </div>
            <div class="indicator-box indicator-${macdStatus === 'green' ? 'green' : 'red'}">
                <div class="indicator-label">MACD Histogram</div>
                <div class="indicator-value">${macdStatus === 'green' ? '🟢 Green' : '🔴 Red'}</div>
                <div style="margin-top: 8px; font-size: 0.9rem;">Value: ${macdValue}</div>
            </div>
            ${macdCrossover ? `
                <div class="indicator-box indicator-${macdCrossover.type === 'bullish' ? 'green' : 'red'}">
                    <div class="indicator-label">Latest Crossover</div>
                    <div class="indicator-value">${macdCrossover.type === 'bullish' ? '🟢 Bullish' : '🔴 Bearish'}</div>
                </div>
            ` : '<p style="text-align: center; opacity: 0.6;">No recent crossover</p>'}
        </div>
    `;
    
    if (data.signals && data.signals.length > 0) {
        data.signals.forEach(signal => {
            html += `
                <div class="signal-box signal-${signal.type.toLowerCase()}">
                    <div>⚡ ${signal.type} SIGNAL</div>
                    <div class="signal-reason">${signal.reason}</div>
                </div>
            `;
        });
    } else {
        html += `
            <div class="signal-box signal-neutral">
                <div>No Active Signals</div>
                <div class="signal-reason">Waiting for buy/sell conditions</div>
            </div>
        `;
    }
    
    container.innerHTML = html;
}

function loadTradingViewChart(symbol) {
    const container = document.getElementById('tradingviewChart');
    container.innerHTML = '';
    
    new TradingView.widget({
        "width": "100%",
        "height": 500,
        "symbol": `PSX:${symbol}`,
        "interval": "D",
        "timezone": "Asia/Karachi",
        "theme": "light",
        "style": "1",
        "locale": "en",
        "toolbar_bg": "#f1f3f6",
        "enable_publishing": false,
        "hide_side_toolbar": false,
        "allow_symbol_change": true,
        "container_id": "tradingviewChart",
        "studies": [
            "MACD@tv-basicstudies",
            "RSI@tv-basicstudies"
        ]
    });
}

async function addStock(e) {
    e.preventDefault();
    
    const symbol = document.getElementById('stockSymbol').value.toUpperCase();
    const name = document.getElementById('stockName').value;
    
    try {
        const response = await fetch('api/watchlist.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ symbol, name })
        });
        
        const result = await response.json();
        
        if (result.success) {
            document.getElementById('addStockModal').classList.remove('active');
            document.getElementById('addStockForm').reset();
            loadWatchlist();
        } else {
            alert(result.message);
        }
    } catch (error) {
        console.error('Error adding stock:', error);
        alert('Error adding stock');
    }
}

async function removeStock(id, event) {
    event.stopPropagation();
    
    if (!confirm('Are you sure you want to remove this stock?')) {
        return;
    }
    
    try {
        const response = await fetch('api/watchlist.php', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id })
        });
        
        const result = await response.json();
        
        if (result.success) {
            loadWatchlist();
        }
    } catch (error) {
        console.error('Error removing stock:', error);
    }
}

function populateSettings() {
    document.getElementById('renko_percentage').value = settings.renko_percentage || 2;
    document.getElementById('macd_fast_length').value = settings.macd_fast_length || 9;
    document.getElementById('macd_slow_length').value = settings.macd_slow_length || 21;
    document.getElementById('macd_signal_smoothing').value = settings.macd_signal_smoothing || 5;
    document.getElementById('rsi_length').value = settings.rsi_length || 14;
    document.getElementById('rsi_smoothing_period').value = settings.rsi_smoothing_period || 21;
}

async function saveSettings(e) {
    e.preventDefault();
    
    const newSettings = {
        renko_percentage: document.getElementById('renko_percentage').value,
        renko_source: 'close',
        macd_fast_length: document.getElementById('macd_fast_length').value,
        macd_slow_length: document.getElementById('macd_slow_length').value,
        macd_signal_smoothing: document.getElementById('macd_signal_smoothing').value,
        macd_type: 'EMA',
        rsi_length: document.getElementById('rsi_length').value,
        rsi_smoothing_type: 'EMA',
        rsi_smoothing_period: document.getElementById('rsi_smoothing_period').value
    };
    
    try {
        const response = await fetch('api/settings.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(newSettings)
        });
        
        const result = await response.json();
        
        if (result.success) {
            settings = newSettings;
            document.getElementById('settingsModal').classList.remove('active');
            
            if (currentSymbol) {
                analyzeStock(currentSymbol);
            }
            
            alert('Settings saved successfully!');
        } else {
            alert('Error saving settings');
        }
    } catch (error) {
        console.error('Error saving settings:', error);
        alert('Error saving settings');
    }
}