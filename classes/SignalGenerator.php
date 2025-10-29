<?php
require_once 'TechnicalIndicators.php';

class SignalGenerator {
    
    public static function generateSignals($renkoBoxes, $rsiCrossovers, $macdCrossovers) {
        $signals = [];
        
        $recentRenkoBoxes = array_slice($renkoBoxes, -2);
        
        if (count($recentRenkoBoxes) >= 2) {
            $twoGreenBoxes = ($recentRenkoBoxes[0]['type'] === 'green' && 
                            $recentRenkoBoxes[1]['type'] === 'green');
            $twoRedBoxes = ($recentRenkoBoxes[0]['type'] === 'red' && 
                          $recentRenkoBoxes[1]['type'] === 'red');
            
            $recentRSICrossover = !empty($rsiCrossovers) ? end($rsiCrossovers) : null;
            $recentMACDCrossover = !empty($macdCrossovers) ? end($macdCrossovers) : null;
            
            if ($twoGreenBoxes && $recentRSICrossover && $recentRSICrossover['type'] === 'bullish') {
                $signals[] = [
                    'type' => 'BUY',
                    'reason' => 'Two green Renko boxes + RSI bullish crossover',
                    'strength' => 'strong',
                    'timestamp' => time()
                ];
            }
            
            if ($twoGreenBoxes && $recentMACDCrossover && $recentMACDCrossover['type'] === 'bullish') {
                $signals[] = [
                    'type' => 'BUY',
                    'reason' => 'Two green Renko boxes + MACD bullish crossover',
                    'strength' => 'strong',
                    'timestamp' => time()
                ];
            }
            
            if ($twoRedBoxes && $recentRSICrossover && $recentRSICrossover['type'] === 'bearish') {
                $signals[] = [
                    'type' => 'SELL',
                    'reason' => 'Two red Renko boxes + RSI bearish crossover',
                    'strength' => 'strong',
                    'timestamp' => time()
                ];
            }
            
            if ($twoRedBoxes && $recentMACDCrossover && $recentMACDCrossover['type'] === 'bearish') {
                $signals[] = [
                    'type' => 'SELL',
                    'reason' => 'Two red Renko boxes + MACD bearish crossover',
                    'strength' => 'strong',
                    'timestamp' => time()
                ];
            }
        }
        
        return $signals;
    }
    
    public static function analyzeStock($prices, $settings) {
        $renkoPct = $settings['renko_percentage'];
        $macdFast = $settings['macd_fast_length'];
        $macdSlow = $settings['macd_slow_length'];
        $macdSignal = $settings['macd_signal_smoothing'];
        $rsiLength = $settings['rsi_length'];
        $rsiSmoothing = $settings['rsi_smoothing_period'];
        
        $renkoBoxes = TechnicalIndicators::calculateRenkoBoxes($prices, $renkoPct);
        $macdData = TechnicalIndicators::calculateMACD($prices, $macdFast, $macdSlow, $macdSignal);
        $rsi = TechnicalIndicators::calculateRSI($prices, $rsiLength);
        $smoothedRSI = TechnicalIndicators::smoothRSI($rsi, $rsiSmoothing);
        
        $rsiCrossovers = TechnicalIndicators::detectCrossover($smoothedRSI, 50);
        $macdCrossovers = TechnicalIndicators::detectMACDCrossover($macdData);
        
        $signals = self::generateSignals($renkoBoxes, $rsiCrossovers, $macdCrossovers);
        
        $latestRenko = !empty($renkoBoxes) ? end($renkoBoxes) : null;
        $latestRSI = !empty($smoothedRSI) ? end($smoothedRSI) : 50;
        
        $histogramValues = array_values($macdData['histogram']);
        $latestMACD = !empty($histogramValues) ? end($histogramValues) : 0;
        
        return [
            'renko' => [
                'boxes' => $renkoBoxes,
                'latest' => $latestRenko,
                'count' => count($renkoBoxes)
            ],
            'rsi' => [
                'values' => $smoothedRSI,
                'latest' => $latestRSI,
                'crossovers' => $rsiCrossovers,
                'status' => $latestRSI > 50 ? 'above_50' : 'below_50'
            ],
            'macd' => [
                'data' => $macdData,
                'latest_histogram' => $latestMACD,
                'crossovers' => $macdCrossovers,
                'status' => $latestMACD > 0 ? 'green' : 'red'
            ],
            'signals' => $signals
        ];
    }
}
?>