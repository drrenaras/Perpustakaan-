<?php
require 'db.php';
header('Location: ' . BASE . (empty($_SESSION['id_user']) ? 'login.php' : 'dashboard.php'));
