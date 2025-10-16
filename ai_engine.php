
<?php
// app/ai_engine.php - simple keyword scoring engine for demo (not a medical device)
require_once __DIR__ . '/db.php';

function diagnose_symptoms($inputText, $chickenType='other', $ageWeeks=0) {
    global $pdo;
    $text = mb_strtolower($inputText ?? '');
    $stmt = $pdo->query("SELECT id, name, keywords, description, treatment, prevention FROM diseases");
    $diseases = $stmt->fetchAll();

    $results = [];
    foreach ($diseases as $d) {
        $score = 0;
        $found = [];
        $kw = array_filter(array_map('trim', explode(',', mb_strtolower($d['keywords']))));
        foreach ($kw as $word) {
            if ($word === '') continue;
            if (mb_strpos($text, $word) !== false) {
                $score += 2; $found[] = $word;
            }
        }
        // Light heuristics by age/type (example: coccidiosis common under 8 weeks)
        if (stripos($d['name'], 'Coccidiosis') !== false && $ageWeeks <= 8) $score += 1;
        if (stripos($d['name'], 'Newcastle') !== false && $ageWeeks >= 3) $score += 1;

        if ($score > 0) {
            $results[] = [
                'disease' => $d['name'],
                'score' => $score,
                'matched_keywords' => $found,
                'description' => $d['description'],
                'treatment' => $d['treatment'],
                'prevention' => $d['prevention'],
            ];
        }
    }
    // sort by score desc
    usort($results, function($a,$b){ return $b['score'] <=> $a['score']; });

    // Normalize a simple confidence (0-1)
    $max = max(array_column($results ?: [['score'=>1]], 'score'));
    foreach ($results as &$r) {
        $r['confidence'] = round(min(1, $r['score'] / ($max ?: 1)), 2);
    }

    return array_slice($results, 0, 5);
}
?>
