
<?php
// app/controllers/DiagnosisController.php
require_once __DIR__ . '/../ai_engine.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../db.php';

function handle_diagnosis_submit() {
    $input = trim($_POST['symptoms'] ?? '');
    $type = $_POST['chicken_type'] ?? 'other';
    $age = (int)($_POST['age_weeks'] ?? 0);
    if ($input === '') {
        $_SESSION['flash'] = 'Please enter symptoms.';
        redirect('index.php?page=diagnose');
    }
    $results = diagnose_symptoms($input, $type, $age);

    // save log
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO diagnoses (user_id, input_text, chicken_type, age_weeks, results_json) VALUES (?, ?, ?, ?, JSON_OBJECT())");
    $uid = $_SESSION['user']['id'] ?? null;
    $stmt->execute([$uid, $input, $type, $age]);
    $_SESSION['diag_results'] = $results;
    $_SESSION['diag_input'] = ['symptoms'=>$input, 'chicken_type'=>$type, 'age_weeks'=>$age];
    redirect('index.php?page=diagnosis_result');
}
?>
