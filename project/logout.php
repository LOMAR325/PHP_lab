<?php
session_start();
session_destroy();   // удалить сессию целиком: и вход, и корзину

header("Location: index.php");
exit;
