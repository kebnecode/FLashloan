<?php
require_once 'config/bootstrap.php';

// Destroy session
session_destroy();

// Redirect to login page
redirect('/login.php');