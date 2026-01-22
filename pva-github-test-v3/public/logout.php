<?php
require __DIR__.'/includes/db.php';
session_destroy();
header("Location: index.php");
exit;
