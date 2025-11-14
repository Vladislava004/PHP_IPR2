<?php
require_once 'Database.php';

class Auth {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function checkApiKey($apiKey) {
    $keyHash = md5($apiKey);
    $stmt = $this->conn->prepare("SELECT * FROM api_keys WHERE api_key = :key AND is_active = 1");
    $stmt->bindParam(':key', $keyHash);
    $stmt->execute();
    return $stmt->rowCount() > 0;
}

}
?>
