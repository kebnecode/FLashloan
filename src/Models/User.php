<?php

namespace App\Models;

use App\Database\Database;

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($data)
    {
        $sql = "INSERT INTO users (wallet_address, email, password, full_name, phone, role) VALUES (?, ?, ?, ?, ?, ?)";
        $this->db->query($sql, [
            $data['wallet_address'] ?? null,
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['full_name'],
            $data['phone'] ?? null,
            $data['role'] ?? 'user'
        ]);
        return $this->db->lastInsertId();
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ?";
        return $this->db->fetch($sql, [$email]);
    }

    public function findByWalletAddress($walletAddress)
    {
        $sql = "SELECT * FROM users WHERE wallet_address = ?";
        return $this->db->fetch($sql, [$walletAddress]);
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM users WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }

    public function update($id, $data)
    {
        $fields = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            if ($key === 'password') {
                $fields[] = "$key = ?";
                $params[] = password_hash($value, PASSWORD_DEFAULT);
            } else {
                $fields[] = "$key = ?";
                $params[] = $value;
            }
        }
        
        $params[] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        return $this->db->query($sql, $params);
    }

    public function updateBalance($userId, $amount, $operation = 'add')
    {
        $this->db->beginTransaction();
        try {
            if ($operation === 'add') {
                $sql = "UPDATE users SET balance = balance + ? WHERE id = ?";
            } else {
                $sql = "UPDATE users SET balance = balance - ? WHERE id = ? AND balance >= ?";
                $result = $this->db->fetch($sql, [$amount, $userId, $amount]);
                if (!$result) {
                    throw new \Exception("Insufficient balance");
                }
            }
            $this->db->query($sql, [$amount, $userId]);
            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function getAllUsers($limit = 50, $offset = 0)
    {
        $sql = "SELECT id, wallet_address, email, full_name, role, balance, is_verified, created_at FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }

    public function count()
    {
        $sql = "SELECT COUNT(*) FROM users";
        return $this->db->fetchColumn($sql);
    }

    public function verifyUser($userId)
    {
        $sql = "UPDATE users SET is_verified = TRUE WHERE id = ?";
        return $this->db->query($sql, [$userId]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM users WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }
}