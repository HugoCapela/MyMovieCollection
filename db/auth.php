<?php

    session_start();

    /*
    |--------------------------------------------------------------------------
    | CHECK IF USER IS LOGGED IN
    |--------------------------------------------------------------------------
    */
    function isLoggedIn()
    {
        return isset($_SESSION['id_user']);
    }

    /*
    |--------------------------------------------------------------------------
    | REQUIRE LOGIN
    |--------------------------------------------------------------------------
    */
    function requireLogin()
    {
        if (!isLoggedIn()) {

            header('Location: index.php?p=login');
            exit;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK IF USER IS ADMIN
    |--------------------------------------------------------------------------
    */
    function isAdmin()
    {
        return isset($_SESSION['role']) &&
            $_SESSION['role'] === 'admin';
    }

    /*
    |--------------------------------------------------------------------------
    | REQUIRE ADMIN
    |--------------------------------------------------------------------------
    */
    function requireAdmin()
    {
        requireLogin();

        if (!isAdmin()) {
            header('Location: index.php');
            exit;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET CURRENT USER
    |--------------------------------------------------------------------------
    */
    function currentUser()
    {
        return [
            'id_user' => $_SESSION['id_user'] ?? null,
            'username' => $_SESSION['username'] ?? null,
            'role' => $_SESSION['role'] ?? null
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | GET CURRENT USER ID
    |--------------------------------------------------------------------------
    */
    function getUserId() {
        $currentUser = currentUser();
        return $currentUser['id_user'];
    }

?>