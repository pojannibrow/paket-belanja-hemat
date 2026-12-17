<?php

if (PHP_SAPI !== 'cli') {
    exit;
}
$password = rtrim((string) fgets(STDIN), "\r\n");
if (strlen($password) < 12) {
    fwrite(STDERR, "Gunakan sandi minimal 12 karakter.\n");
    exit(1);
}
echo password_hash($password, PASSWORD_DEFAULT), PHP_EOL;
