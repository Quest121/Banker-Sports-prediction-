<?php
require_once 'config.php';

// This script should be set up as a cron job to run periodically
// Example: * * * * * php /path/to/cron.php >/dev/null 2>&1

// Update prediction results from sports API
function updatePredictionResults() {
    global $pdo;
    
    // Get API key and URL from settings
    $api_key = getSetting('sports_api_key');
    $api_url = getSetting('sports_api_url');
    
    if (!$api_key || !$api_url) {
        error_log("Sports API configuration missing");
        return;
    }
    
    // Build API URL
    $url = $api_url . "?met=Livescore&APIkey=" . $api_key;
    
    // Make API request
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => false,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 5
    ]);
    
    $result = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200 || !$result) {
        error_log("Failed to fetch data from sports API. HTTP Code: $http_code");
        return;
    }
    
    $data = json_decode($result, true);
    
    if (!$data || !isset($data['result'])) {
        error_log("Invalid response from sports API");
        return;
    }
    
    // Process each match result
    foreach ($data['result'] as $match) {
        if (!isset($match['event_home_team'], $match['event_away_team'], $match['event_final_result'], $match['league_name'])) {
            continue;
        }
        
        // Find predictions for this match
        $stmt = $pdo->prepare("
            SELECT id, prediction_text 
            FROM predictions 
            WHERE team_home = ? AND team_away = ? AND league = ? AND status = 'pending'
        ");
        $stmt->execute([$match['event_home_team'], $match['event_away_team'], $match['league_name']]);
        $predictions = $stmt->fetchAll();
        
        foreach ($predictions as $prediction) {
            $result = determinePredictionResult($prediction['prediction_text'], $match['event_final_result']);
            
            $update_stmt = $pdo->prepare("
                UPDATE predictions 
                SET result = ?, status = ?, updated_at = NOW() 
                WHERE id = ?
            ");
            $update_stmt->execute([$match['event_final_result'], $result, $prediction['id']]);
        }
    }
    
    error_log("Prediction results updated successfully");
}

// Determine if prediction was correct
function determinePredictionResult($prediction, $actual_result) {
    // Parse actual result
    $score_parts = explode('-', $actual_result);
    if (count($score_parts) !== 2) {
        return 'pending';
    }
    
    $home_score = intval(trim($score_parts[0]));
    $away_score = intval(trim($score_parts[1]));
    
    // Check different prediction types
    if (stripos($prediction, 'over') !== false && stripos($prediction, 'under') === false) {
        // Over X goals prediction
        preg_match('/over\s*([\d\.]+)/i', $prediction, $matches);
        if (count($matches) >= 2) {
            $threshold = floatval($matches[1]);
            $total_goals = $home_score + $away_score;
            return $total_goals > $threshold ? 'won' : 'lost';
        }
    } elseif (stripos($prediction, 'under') !== false) {
        // Under X goals prediction
        preg_match('/under\s*([\d\.]+)/i', $prediction, $matches);
        if (count($matches) >= 2) {
            $threshold = floatval($matches[1]);
            $total_goals = $home_score + $away_score;
            return $total_goals < $threshold ? 'won' : 'lost';
        }
    } elseif (stripos($prediction, '1x2') !== false || stripos($prediction, 'home win') !== false || 
              stripos($prediction, 'draw') !== false || stripos($prediction, 'away win') !== false) {
        // 1X2 prediction
        if (stripos($prediction, 'home win') !== false || stripos($prediction, '1') !== false) {
            return $home_score > $away_score ? 'won' : 'lost';
        } elseif (stripos($prediction, 'draw') !== false || stripos($prediction, 'x') !== false) {
            return $home_score === $away_score ? 'won' : 'lost';
        } elseif (stripos($prediction, 'away win') !== false || stripos($prediction, '2') !== false) {
            return $away_score > $home_score ? 'won' : 'lost';
        }
    } elseif (stripos($prediction, 'btts') !== false) {
        // Both teams to score prediction
        $btts_yes = stripos($prediction, 'yes') !== false;
        $both_scored = $home_score > 0 && $away_score > 0;
        return ($btts_yes && $both_scored) || (!$btts_yes && !$both_scored) ? 'won' : 'lost';
    }
    
    // Default to pending if we can't determine the result
    return 'pending';
}

// Run the update
updatePredictionResults();
?>