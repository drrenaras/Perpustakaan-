<?php
require 'db.php';
session_destroy();
header('Location: ' . BASE . 'login.php');
