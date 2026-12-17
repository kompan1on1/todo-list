<?php 

declare(strict_types=1); 

class Auth 
{
    static public function ensure_session_started(): void 
    {
        if (session_status() === PHP_SESSION_NONE)  
        {
            session_start(); 
        }
    }

    static public function require_auth(string $login_url = 'login.php'): int 
    {
        Auth::ensure_session_started();

        if (!isset($_SESSION['user_id'])) 
        {
            header("Location: {$login_url}");
            exit;
        }

        return (int) $_SESSION['user_id'];
    }

    static public function redirect_if_authenticated(string $home_url = 'index.php'): void 
    {
        Auth::ensure_session_started();

        if (isset($_SESSION['user_id']))
        {
            header("Location: {$home_url}"); 
            exit; 
        }
    }

    static public function login_user(int $user_id, string $username): void 
    {
        Auth::ensure_session_started();

        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;  
    }

    static public function logout_user(string $login_url = 'login.php'): void 
    {
        Auth::ensure_session_started();

        $_SESSION = []; 
        session_destroy(); 

        header("Location: {$login_url}"); 
        exit; 
    }
}
