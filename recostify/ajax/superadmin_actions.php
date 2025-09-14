<?php
// File: ajax/superadmin_actions.php
declare(strict_types=1);

header('Content-Type: application/json');

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../classes/Superadmin.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']); exit;
}

$action = $_POST['action'] ?? '';
$sa     = new Superadmin($db);

try {
    switch ($action) {
        case 'create_admin': {
            try {
                $ok = $sa->createAdmin(
                    trim((string)($_POST['name'] ?? '')),
                    trim((string)($_POST['email'] ?? '')),
                    trim((string)($_POST['username'] ?? '')),
                    (string)($_POST['password'] ?? '')
                );
                echo json_encode(['success' => (bool)$ok]);
            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'error' => 'Email/username already exists or invalid input.']);
            }
            break;
        }

        case 'delete_admin': {
            $ok = $sa->deleteAdmin((int)($_POST['id'] ?? 0));
            echo json_encode(['success' => (bool)$ok]);
            break;
        }

        case 'list_admins': {
            echo json_encode($sa->getAdmins());
            break;
        }

        case 'get_admin': {
            $id = (int)($_POST['id'] ?? 0);
            echo json_encode($sa->getAdmin($id));
            break;
        }

        case 'update_admin': {
            $id       = (int)($_POST['id'] ?? 0);
            $name     = trim((string)($_POST['name'] ?? ''));
            $email    = trim((string)($_POST['email'] ?? ''));
            $username = trim((string)($_POST['username'] ?? ''));
            $password = (string)($_POST['password'] ?? ''); // optional

            if ($id <= 0 || $name === '' || $email === '' || $username === '') {
                echo json_encode(['success' => false, 'error' => 'Missing required fields.']); break;
            }

            try {
                $ok = $sa->updateAdmin($id, $name, $email, $username, $password);
                echo json_encode(['success' => (bool)$ok]);
            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'error' => 'Email/username already exists or invalid input.']);
            }
            break;
        }

        default:
            echo json_encode(['success' => false, 'error' => 'Unknown action']);
    }
} catch (Throwable $e) {
    echo json_encode(['success' => false, 'error' => 'Server error']);
}
