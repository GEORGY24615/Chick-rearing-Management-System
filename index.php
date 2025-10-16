
<?php
// public/index.php - minimal router
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/db.php';

$page = $_GET['page'] ?? 'home';

ob_start();
switch ($page) {
    case 'home':          require __DIR__ . '/../views/home.php'; break;
    case 'login':         require __DIR__ . '/../views/login.php'; break;
    case 'register':      require __DIR__ . '/../views/register.php'; break;
    case 'logout':        session_destroy(); redirect('index.php'); break;
    case 'dashboard':     require __DIR__ . '/../views/dashboard.php'; break;
    case 'diagnose':      require __DIR__ . '/../views/diagnosis_form.php'; break;
    case 'diagnosis_result': require __DIR__ . '/../views/diagnosis_result.php'; break;
    case 'guidelines':    require __DIR__ . '/../views/guidelines.php'; break;
    case 'schedule':      require __DIR__ . '/../views/schedule.php'; break;
    case 'admin_diseases': require __DIR__ . '/../views/admin/diseases.php'; break;
    case 'admin_disease_form': require __DIR__ . '/../views/admin/disease_form.php'; break;
    case 'cover':         require __DIR__ . '/../views/cover.php'; break;
case 'calendar':      require __DIR__ . '/../views/calendar.php'; break;
    case 'diagnose_submit':
        require_once __DIR__ . '/../app/controllers/DiagnosisController.php';
        handle_diagnosis_submit(); exit;
    case 'auth_login':
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        if (($user = find_user_by_email($email)) && password_verify($pass, $user['password_hash'])) {
            $_SESSION['user'] = $user; redirect('index.php?page=dashboard');
        } else {
            $_SESSION['flash'] = 'Invalid credentials.'; redirect('index.php?page=login');
        }
        break;
    case 'auth_register':
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        if ($name && $email && $pass) {
            if (find_user_by_email($email)) { $_SESSION['flash'] = 'Email already registered.'; redirect('index.php?page=register'); }
            create_user($name, $email, $pass);
            $_SESSION['flash'] = 'Registration successful. Please log in.'; redirect('index.php?page=login');
        } else {
            $_SESSION['flash'] = 'All fields are required.'; redirect('index.php?page=register');
        }
        break;
    default:              http_response_code(404); echo "<h2>404 - Page not found</h2>"; break;
}
$content = ob_get_clean();
require __DIR__ . '/../views/layout/header.php';
echo $content;
require __DIR__ . '/../views/layout/footer.php';
?>
