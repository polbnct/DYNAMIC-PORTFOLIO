<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

function handleUpload($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return null;
    $targetDir = "../uploads/";
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
    $fileName = uniqid() . '_' . basename($file["name"]);
    $targetPath = $targetDir . $fileName;
    if (move_uploaded_file($file["tmp_name"], $targetPath)) {
        return "uploads/" . $fileName;
    }
    return null;
}

if ($method === 'GET') {
    $response = ['auth' => isset($_SESSION['user_id'])];

    if ($action === 'get_home') {
        $stmt = $pdo->query("SELECT content FROM about ORDER BY id ASC");
        $response['about'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $stmt = $pdo->query("SELECT * FROM skills");
        $response['skills'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    elseif ($action === 'get_projects') {
        $stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
        $response['projects'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    elseif ($action === 'get_certs') {
        $stmt = $pdo->query("SELECT * FROM certifications ORDER BY date_issued DESC");
        $response['certifications'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    elseif ($action === 'logout') {
        session_destroy();
        header("Location: ../index.php");
        exit;
    }
    echo json_encode($response);
    exit;
}

if ($action === 'login' && $method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $username = $input['username'];
    $password = $input['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    }
    exit;
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if ($method === 'POST') {
    
    if ($action === 'update_about') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['paragraphs']) || !is_array($input['paragraphs'])) {
            echo json_encode(['success' => false, 'error' => 'Invalid data format']);
            exit;
        }

        $paragraphs = $input['paragraphs']; 

        try {
            $pdo->beginTransaction();
            $pdo->exec("DELETE FROM about");
            
            $stmt = $pdo->prepare("INSERT INTO about (content) VALUES (?)");
            foreach ($paragraphs as $text) {
                if (trim($text) !== '') {
                    $stmt->execute([$text]);
                }
            }
            $pdo->commit();
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    elseif ($action === 'add_skill') {
        $input = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("INSERT INTO skills (name) VALUES (?)");
        $stmt->execute([$input['name']]);
        echo json_encode(['success' => true]);
    }
    elseif ($action === 'update_skill') {
        $input = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("UPDATE skills SET name = ? WHERE id = ?");
        $stmt->execute([$input['name'], $input['id']]);
        echo json_encode(['success' => true]);
    }
    elseif ($action === 'delete_skill') {
        $input = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
        $stmt->execute([$input['id']]);
        echo json_encode(['success' => true]);
    }

    elseif ($action === 'save_project') {
        $id = $_POST['id'] ?? null;
        $imagePath = handleUpload($_FILES['image'] ?? null);
        
        if ($id) {
            $sql = "UPDATE projects SET title=?, description=?, technologies=?, link=?";
            $params = [$_POST['title'], $_POST['description'], $_POST['technologies'], $_POST['link']];
            if ($imagePath) { $sql .= ", image_path=?"; $params[] = $imagePath; }
            $sql .= " WHERE id=?"; $params[] = $id;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            $stmt = $pdo->prepare("INSERT INTO projects (title, description, technologies, link, image_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['title'], $_POST['description'], $_POST['technologies'], $_POST['link'], $imagePath]);
        }
        echo json_encode(['success' => true]);
    }
    elseif ($action === 'delete_project') {
        $input = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->execute([$input['id']]);
        echo json_encode(['success' => true]);
    }

    elseif ($action === 'save_cert') {
        $id = $_POST['id'] ?? null;
        $imagePath = handleUpload($_FILES['image'] ?? null);

        if ($id) {
            $sql = "UPDATE certifications SET title=?, issuer=?, date_issued=?, credential_id=?, description=?";
            $params = [$_POST['title'], $_POST['issuer'], $_POST['date_issued'], $_POST['credential_id'], $_POST['description']];
            if ($imagePath) { $sql .= ", image_path=?"; $params[] = $imagePath; }
            $sql .= " WHERE id=?"; $params[] = $id;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            $stmt = $pdo->prepare("INSERT INTO certifications (title, issuer, date_issued, credential_id, description, image_path) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['title'], $_POST['issuer'], $_POST['date_issued'], $_POST['credential_id'], $_POST['description'], $imagePath]);
        }
        echo json_encode(['success' => true]);
    }
    elseif ($action === 'delete_cert') {
        $input = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("DELETE FROM certifications WHERE id = ?");
        $stmt->execute([$input['id']]);
        echo json_encode(['success' => true]);
    }
}
?>
