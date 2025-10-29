# Data Directory

This directory is used to store historical price data for PSX stocks in JSON format.

## Usage

Place JSON files named after stock symbols (e.g., `OGDC.json`, `PPL.json`) in this directory.

The `DataProvider` class will automatically load these files if they exist, falling back to demo data generation if not found.

## JSON Format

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
    }
  ]
}
```

## Integration

See `DATA_INTEGRATION.md` in the root directory for detailed instructions on integrating real PSX market data.