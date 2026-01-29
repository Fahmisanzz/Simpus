<?php
namespace App\Core;

class Flasher
{
    public static function setFlash($status, $message, $title = '')
    {
        $_SESSION['flash'] = [
            'status' => $status,   // 'success', 'error', 'warning', 'info'
            'message' => $message,
            'title' => $title
        ];
    }

    public static function flash()
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
