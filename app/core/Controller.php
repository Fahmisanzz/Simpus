<?php
namespace App\Core;

class Controller
{
    protected function checkRole($allowedRoles)
    {
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowedRoles)) {
            // Log access attempt?
            header("Location: " . base_url('?page=dashboard'));
            exit;
        }
    }
}
