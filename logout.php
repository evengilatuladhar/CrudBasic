<?php
session_start();
session_destroy();
header("Location: index.php"); // Redirect to index
exit(); // Ensure no further code is executed
