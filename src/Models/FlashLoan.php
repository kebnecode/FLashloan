<?php

namespace App\Models;

use App\Database\Database;

class FlashLoan
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function createRequest($data)
    {
        $sql = "INSERT INTO flash_loan_requests (user_id, amount, token_address, token_symbol, status, repayment_amount, fee_amount) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $this->db->query($sql, [
            $data['user_id'],
            $data['amount'],
            $data['token_address'],
            $data['token_symbol'],
            'pending',
            $data['repayment_amount'],
            $data['fee_amount']
        ]);
        return $this->db->lastInsertId();
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM flash_loan_requests WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }

    public function findByUserId($userId, $limit = 50, $offset = 0)
    {
        $sql = "SELECT * FROM flash_loan_requests WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, [$userId, $limit, $offset]);
    }

    public function getAllRequests($status = null, $limit = 50, $offset = 0)
    {
        $params = [];
        $whereClause = "";
        
        if ($status) {
            $whereClause = "WHERE status = ?";
            $params[] = $status;
        }
        
        $params[] = $limit;
        $params[] = $offset;
        
        $sql = "SELECT flr.*, u.full_name, u.email FROM flash_loan_requests flr 
                JOIN users u ON flr.user_id = u.id 
                $whereClause 
                ORDER BY flr.created_at DESC 
                LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($sql, $params);
    }

    public function updateStatus($id, $status, $transactionHash = null)
    {
        $sql = "UPDATE flash_loan_requests SET status = ?, transaction_hash = ?, executed_at = ? WHERE id = ?";
        return $this->db->query($sql, [
            $status,
            $transactionHash,
            $status === 'executed' ? date('Y-m-d H:i:s') : null,
            $id
        ]);
    }

    public function markAsRepaid($id)
    {
        $sql = "UPDATE flash_loan_requests SET status = 'repaid', repaid_at = ? WHERE id = ?";
        return $this->db->query($sql, [date('Y-m-d H:i:s'), $id]);
    }

    public function countByStatus($status = null)
    {
        $params = [];
        $whereClause = "";
        
        if ($status) {
            $whereClause = "WHERE status = ?";
            $params[] = $status;
        }
        
        $sql = "SELECT COUNT(*) FROM flash_loan_requests $whereClause";
        return $this->db->fetchColumn($sql, $params);
    }

    public function getTotalVolume()
    {
        $sql = "SELECT SUM(amount) as total_volume, COUNT(*) as total_requests FROM flash_loan_requests WHERE status IN ('executed', 'repaid')";
        return $this->db->fetch($sql);
    }

    public function getPendingRequests()
    {
        $sql = "SELECT flr.*, u.full_name, u.email FROM flash_loan_requests flr 
                JOIN users u ON flr.user_id = u.id 
                WHERE flr.status = 'pending' 
                ORDER BY flr.created_at ASC";
        return $this->db->fetchAll($sql);
    }

    public function approveRequest($id)
    {
        $sql = "UPDATE flash_loan_requests SET status = 'approved' WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }

    public function rejectRequest($id)
    {
        $sql = "UPDATE flash_loan_requests SET status = 'failed' WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }
}