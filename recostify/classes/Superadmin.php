<?php
// File: classes/Superadmin.php
class Superadmin {
    private $db;
    public function __construct($db) { $this->db = $db; }

    // Create an admin (requires unique email/username)
    public function createAdmin($name, $email, $username, $password) {
        $stmt = $this->db->prepare("
            INSERT INTO users (name, email, username, password, role)
            VALUES (?, ?, ?, ?, 'admin')
        ");
        return $stmt->execute([$name, $email, $username, hash('sha256', $password)]);
    }

    public function deleteAdmin($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id=? AND role='admin'");
        return $stmt->execute([$id]);
    }

    public function getAdmins() {
        $stmt = $this->db->prepare("SELECT id, name, email, username FROM users WHERE role='admin' ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // NEW: get single admin by id (without password)
    public function getAdmin($id) {
        $stmt = $this->db->prepare("SELECT id, name, email, username FROM users WHERE id=? AND role='admin' LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    // NEW: update admin; if $password is empty, don’t change it
    public function updateAdmin($id, $name, $email, $username, $password = '') {
        if ($password !== '') {
            $stmt = $this->db->prepare("
                UPDATE users SET name=?, email=?, username=?, password=?
                WHERE id=? AND role='admin'
            ");
            return $stmt->execute([$name, $email, $username, hash('sha256', $password), $id]);
        } else {
            $stmt = $this->db->prepare("
                UPDATE users SET name=?, email=?, username=?
                WHERE id=? AND role='admin'
            ");
            return $stmt->execute([$name, $email, $username, $id]);
        }
    }
}
