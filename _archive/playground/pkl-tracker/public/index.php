<?php
session_start();
$config = require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/core/Database.php';
require __DIR__ . '/../app/core/Auth.php';
require __DIR__ . '/../app/helpers/csrf.php';

$db = new Database($config['db']);
$route = $_GET['route'] ?? 'dashboard';

function view($path, $data = []) {
  extract($data);
  include __DIR__ . '/../views/layout/header.php';
  include __DIR__ . '/../views/' . $path . '.php';
  include __DIR__ . '/../views/layout/footer.php';
}

// Auth routes
if ($route === 'login' && $_SERVER['REQUEST_METHOD'] === 'GET') {
  include __DIR__ . '/../views/auth/login.php';
  exit;
}
if ($route === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';
  $stmt = $db->pdo()->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
  $stmt->execute([$email]);
  $user = $stmt->fetch();
  if ($user && password_verify($pass, $user['password_hash'])) {
    $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'role'=>$user['role'],'email'=>$user['email']];
    header('Location: ?route=dashboard');
    exit;
  } else {
    $error = 'Email atau password salah';
    include __DIR__ . '/../views/auth/login.php';
    exit;
  }
}
if ($route === 'logout') {
  session_destroy();
  header('Location: ?route=login');
  exit;
}

// Protect routes
if (!Auth::check() && $route !== 'login') {
  header('Location: ?route=login');
  exit;
}

// Dashboard
if ($route === 'dashboard') {
  // contoh statistik sederhana
  $users = $db->pdo()->query('SELECT COUNT(*) c FROM users')->fetch()['c'];
  $projects = $db->pdo()->query('SELECT COUNT(*) c FROM projects WHERE status = "active"')->fetch()['c'];
  $tasksTodo = $db->pdo()->query("SELECT COUNT(*) c FROM tasks WHERE status='todo'")->fetch()['c'];
  $hoursMonth = $db->pdo()->query("SELECT COALESCE(SUM(hours),0) h FROM timesheets WHERE MONTH(entry_date)=MONTH(CURDATE()) AND YEAR(entry_date)=YEAR(CURDATE())")->fetch()['h'];
  view('dashboard', compact('users','projects','tasksTodo','hoursMonth'));
  exit;
}

// Contoh CRUD minimal Task (list + create)
if ($route === 'tasks') {
  $stmt = $db->pdo()->query('SELECT t.*, p.name AS project_name FROM tasks t JOIN projects p ON p.id=t.project_id ORDER BY t.created_at DESC');
  $rows = $stmt->fetchAll();
  view('tasks/index', ['rows'=>$rows]);
  exit;
}
if ($route === 'task.create' && $_SERVER['REQUEST_METHOD']==='GET') {
  $projects = $db->pdo()->query('SELECT id, name FROM projects WHERE status="active"')->fetchAll();
  $users = $db->pdo()->query('SELECT id, name FROM users WHERE is_active=1')->fetchAll();
  view('tasks/create', compact('projects','users'));
  exit;
}
if ($route === 'task.store' && $_SERVER['REQUEST_METHOD']==='POST') {
  csrf_verify();
  Auth::requireRole(['admin']);
  $stmt = $db->pdo()->prepare('INSERT INTO tasks(project_id,title,description,assignee_id,priority,status,due_date,created_by) VALUES(?,?,?,?,?,?,?,?)');
  $stmt->execute([
    $_POST['project_id'], $_POST['title'], $_POST['description'] ?? null, $_POST['assignee_id'] ?: null,
    $_POST['priority'] ?? 'med', 'todo', $_POST['due_date'] ?: null, Auth::user()['id']
  ]);
  header('Location: ?route=tasks');
  exit;
}

http_response_code(404);
echo '404 Not Found';