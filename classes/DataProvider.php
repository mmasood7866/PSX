<?php

class DataProvider {
    
    private static $cache = [];
    
    public static function getPriceData($symbol, $timeframe = 'daily', $limit = 500) {
        $cacheKey = $symbol . '_' . $timeframe;
        
        if (isset(self::$cache[$cacheKey])) {
            $cached = self::$cache[$cacheKey];
            if (time() - $cached['time'] < 300) {
                return $cached['data'];
            }
        }
        
        $priceData = self::fetchPriceDataFromSource($symbol, $timeframe, $limit);
        
        self::$cache[$cacheKey] = [
            'data' => $priceData,
            'time' => time()
        ];
        
        return $priceData;
    }
    
    private static function fetchPriceDataFromSource($symbol, $timeframe, $limit) {
        if (file_exists(__DIR__ . '/../data/' . $symbol . '.json')) {
            $jsonData = file_get_contents(__DIR__ . '/../data/' . $symbol . '.json');
            $data = json_decode($jsonData, true);
            
            if ($data && isset($data[$timeframe])) {
                return $data[$timeframe];
            }
        }
        
        return self::generateRealisticDemoData($symbol, $limit);
    }
    
    private static function generateRealisticDemoData($symbol, $limit = 500) {
        $stockBasePrices = [
            'OGDC' => 120.50,
            'PPL' => 85.75,
            'HBL' => 95.20,
            'LUCK' => 650.00,
            'PSO' => 180.30
        ];
        
        $basePrice = $stockBasePrices[$symbol] ?? 100.00;
        
        $prices = [];
        $currentPrice = $basePrice;
        $trend = 0;
        
        for ($i = 0; $i < $limit; $i++) {
            if ($i % 20 == 0) {
                $trend = (rand(0, 100) > 50) ? 1 : -1;
            }
            
            $volatility = $basePrice * 0.02;
            $trendStrength = $trend * ($basePrice * 0.005);
            $randomChange = (rand(-100, 100) / 100) * $volatility;
            
            $currentPrice = $currentPrice + $trendStrength + $randomChange;
            
            $currentPrice = max($basePrice * 0.7, min($basePrice * 1.3, $currentPrice));
            
            $open = $currentPrice + (rand(-50, 50) / 100);
            $close = $currentPrice;
            $high = max($open, $close) + (rand(0, 100) / 100);
            $low = min($open, $close) - (rand(0, 100) / 100);
            
            $prices[] = [
                'timestamp' => time() - (($limit - $i) * 86400),
                'open' => round($open, 2),
                'high' => round($high, 2),
                'low' => round($low, 2),
                'close' => round($close, 2),
                'volume' => rand(100000, 5000000)
            ];
        }
        
        return $prices;
    }
    
    public static function getTimeframePrices($symbol, $timeframe) {
        $dailyData = self::getPriceData($symbol, 'daily', 500);
        
        if ($timeframe === 'daily') {
            return array_column($dailyData, 'close');
        }
        
        if ($timeframe === 'weekly') {
            return self::aggregateToWeekly($dailyData);
        }
        
        if ($timeframe === 'monthly') {
            return self::aggregateToMonthly($dailyData);
        }
        
        return array_column($dailyData, 'close');
    }
    
    private static function aggregateToWeekly($dailyData) {
        $weeklyPrices = [];
        $weekData = [];
        $currentWeek = null;
        
        foreach ($dailyData as $day) {
            $week = date('Y-W', $day['timestamp']);
            
            if ($currentWeek !== $week) {
                if (!empty($weekData)) {
                    $open = $weekData[0]['open'];
                    $close = end($weekData)['close'];
                    $high = max(array_column($weekData, 'high'));
                    $low = min(array_column($weekData, 'low'));
                    
                    $weeklyPrices[] = $close;
                }
                $weekData = [];
                $currentWeek = $week;
            }
            
            $weekData[] = $day;
        }
        
        if (!empty($weekData)) {
            $weeklyPrices[] = end($weekData)['close'];
        }
        
        return $weeklyPrices;
    }
    
    private static function aggregateToMonthly($dailyData) {
        $monthlyPrices = [];
        $monthData = [];
        $currentMonth = null;
        
        foreach ($dailyData as $day) {
            $month = date('Y-m', $day['timestamp']);
            
            if ($currentMonth !== $month) {
                if (!empty($monthData)) {
                    $open = $monthData[0]['open'];
                    $close = end($monthData)['close'];
                    $high = max(array_column($monthData, 'high'));
                    $low = min(array_column($monthData, 'low'));
                    
                    $monthlyPrices[] = $close;
                }
                $monthData = [];
                $currentMonth = $month;
            }
            
            $monthData[] = $day;
        }
        
        if (!empty($monthData)) {
            $monthlyPrices[] = end($monthData)['close'];
        }
        
        return $monthlyPrices;
    }
}
?>