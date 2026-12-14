<?php
require_once __DIR__ . '/session_guard.php';
end_session();
header('Location: login.php');
exit;
```[cite: 4, 5, 6, 7, 8]