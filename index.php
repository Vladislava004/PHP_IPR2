<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/Auth.php';
require_once __DIR__ . '/models/EmployeeModel.php';

$auth = new Auth();
$headers = getallheaders();

if (!isset($headers['X-API-Key']) || !$auth->checkApiKey($headers['X-API-Key'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$employee = new Employee();
$method = $_SERVER['REQUEST_METHOD'];

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', trim($uri, '/'));
$id = null;

if (isset($parts[1]) && is_numeric($parts[1])) {
    $id = (int)$parts[1];
}

switch ($method) {
    case 'GET':
        if ($id) {
            $data = $employee->get($id);
            if ($data) {
                echo json_encode($data);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "Not found"]);
            }
        } else {
            echo json_encode($employee->getAll());
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['first_name'], $input['last_name'])) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid input"]);
            break;
        }
        $newId = $employee->create($input);
        http_response_code(201);
        echo json_encode(["message" => "Created", "id" => $newId]);
        break;

    case 'PUT':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "ID required"]);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true);
        if ($employee->update($id, $input)) {
            echo json_encode(["message" => "Updated"]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Not found"]);
        }
        break;

    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "ID required"]);
            break;
        }
        if ($employee->delete($id)) {
            echo json_encode(["message" => "Deleted"]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Not found"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
        break;
}
?>
