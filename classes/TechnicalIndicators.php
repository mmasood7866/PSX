<?php
class TechnicalIndicators {
    
    public static function calculateEMA($data, $period) {
        if (count($data) < $period) {
            return [];
        }
        
        $ema = [];
        $multiplier = 2 / ($period + 1);
        
        $sma = array_sum(array_slice($data, 0, $period)) / $period;
        $ema[$period - 1] = $sma;
        
        for ($i = $period; $i < count($data); $i++) {
            $ema[$i] = ($data[$i] - $ema[$i - 1]) * $multiplier + $ema[$i - 1];
        }
        
        return $ema;
    }
    
    public static function calculateMACD($prices, $fastLength = 9, $slowLength = 21, $signalLength = 5) {
        $fastEMA = self::calculateEMA($prices, $fastLength);
        $slowEMA = self::calculateEMA($prices, $slowLength);
        
        $macdLine = [];
        
        $fastKeys = array_keys($fastEMA);
        $slowKeys = array_keys($slowEMA);
        $startIndex = max($fastKeys[0] ?? 0, $slowKeys[0] ?? 0);
        
        for ($i = $startIndex; $i < count($prices); $i++) {
            if (isset($fastEMA[$i]) && isset($slowEMA[$i])) {
                $macdLine[$i] = $fastEMA[$i] - $slowEMA[$i];
            }
        }
        
        if (empty($macdLine)) {
            return [
                'macd' => [],
                'signal' => [],
                'histogram' => []
            ];
        }
        
        $macdKeys = array_keys($macdLine);
        $macdStartIndex = $macdKeys[0];
        
        $reindexedMACD = [];
        foreach ($macdLine as $key => $value) {
            $newKey = $key - $macdStartIndex;
            $reindexedMACD[$newKey] = $value;
        }
        
        $signalEMA = self::calculateEMA($reindexedMACD, $signalLength);
        
        $signalLine = [];
        $histogram = [];
        
        foreach ($signalEMA as $reindexedKey => $signalValue) {
            $originalKey = $reindexedKey + $macdStartIndex;
            if (isset($macdLine[$originalKey])) {
                $signalLine[$originalKey] = $signalValue;
                $histogram[$originalKey] = $macdLine[$originalKey] - $signalValue;
            }
        }
        
        return [
            'macd' => $macdLine,
            'signal' => $signalLine,
            'histogram' => $histogram
        ];
    }
    
    public static function calculateRSI($prices, $period = 14) {
        if (count($prices) < $period + 1) {
            return [];
        }
        
        $gains = [];
        $losses = [];
        
        for ($i = 1; $i < count($prices); $i++) {
            $change = $prices[$i] - $prices[$i - 1];
            $gains[] = $change > 0 ? $change : 0;
            $losses[] = $change < 0 ? abs($change) : 0;
        }
        
        $avgGain = array_sum(array_slice($gains, 0, $period)) / $period;
        $avgLoss = array_sum(array_slice($losses, 0, $period)) / $period;
        
        $rsi = [];
        
        if ($avgLoss == 0) {
            $rsi[] = 100;
        } else {
            $rs = $avgGain / $avgLoss;
            $rsi[] = 100 - (100 / (1 + $rs));
        }
        
        for ($i = $period; $i < count($gains); $i++) {
            $avgGain = (($avgGain * ($period - 1)) + $gains[$i]) / $period;
            $avgLoss = (($avgLoss * ($period - 1)) + $losses[$i]) / $period;
            
            if ($avgLoss == 0) {
                $rsi[] = 100;
            } else {
                $rs = $avgGain / $avgLoss;
                $rsi[] = 100 - (100 / (1 + $rs));
            }
        }
        
        return $rsi;
    }
    
    public static function smoothRSI($rsi, $period = 21) {
        return self::calculateEMA($rsi, $period);
    }
    
    public static function calculateRenkoBoxes($prices, $percentage = 2) {
        if (empty($prices)) {
            return [];
        }
        
        $boxes = [];
        $currentPrice = $prices[0];
        
        $boxes[] = [
            'price' => $currentPrice,
            'type' => 'neutral',
            'timestamp' => 0
        ];
        
        $lastBoxPrice = $currentPrice;
        
        foreach ($prices as $index => $price) {
            while (true) {
                $boxSize = $lastBoxPrice * ($percentage / 100);
                $diff = $price - $lastBoxPrice;
                
                if ($diff >= $boxSize) {
                    $lastBoxPrice = $lastBoxPrice + $boxSize;
                    $boxes[] = [
                        'price' => $lastBoxPrice,
                        'type' => 'green',
                        'timestamp' => $index
                    ];
                } elseif ($diff <= -$boxSize) {
                    $lastBoxPrice = $lastBoxPrice - $boxSize;
                    $boxes[] = [
                        'price' => $lastBoxPrice,
                        'type' => 'red',
                        'timestamp' => $index
                    ];
                } else {
                    break;
                }
            }
        }
        
        return $boxes;
    }
    
    public static function detectCrossover($values, $threshold = null) {
        $crossovers = [];
        
        if (empty($values) || $threshold === null) {
            return $crossovers;
        }
        
        $keys = array_keys($values);
        
        for ($i = 1; $i < count($keys); $i++) {
            $prevKey = $keys[$i - 1];
            $currKey = $keys[$i];
            
            $prevValue = $values[$prevKey];
            $currValue = $values[$currKey];
            
            if ($prevValue < $threshold && $currValue >= $threshold) {
                $crossovers[] = [
                    'index' => $currKey,
                    'type' => 'bullish',
                    'value' => $currValue
                ];
            } elseif ($prevValue > $threshold && $currValue <= $threshold) {
                $crossovers[] = [
                    'index' => $currKey,
                    'type' => 'bearish',
                    'value' => $currValue
                ];
            }
        }
        
        return $crossovers;
    }
    
    public static function detectMACDCrossover($macdData) {
        $crossovers = [];
        $macd = $macdData['macd'];
        $signal = $macdData['signal'];
        
        if (empty($macd) || empty($signal)) {
            return $crossovers;
        }
        
        $macdKeys = array_keys($macd);
        $signalKeys = array_keys($signal);
        $commonKeys = array_intersect($macdKeys, $signalKeys);
        
        if (count($commonKeys) < 2) {
            return $crossovers;
        }
        
        $commonKeys = array_values($commonKeys);
        
        for ($i = 1; $i < count($commonKeys); $i++) {
            $prevKey = $commonKeys[$i - 1];
            $currKey = $commonKeys[$i];
            
            $prevMACD = $macd[$prevKey];
            $currMACD = $macd[$currKey];
            $prevSignal = $signal[$prevKey];
            $currSignal = $signal[$currKey];
            
            if ($prevMACD < $prevSignal && $currMACD >= $currSignal) {
                $crossovers[] = [
                    'index' => $currKey,
                    'type' => 'bullish',
                    'value' => $currMACD
                ];
            } elseif ($prevMACD > $prevSignal && $currMACD <= $currSignal) {
                $crossovers[] = [
                    'index' => $currKey,
                    'type' => 'bearish',
                    'value' => $currMACD
                ];
            }
        }
        
        return $crossovers;
    }
}
?>