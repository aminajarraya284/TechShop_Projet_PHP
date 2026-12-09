<?php
// Copier en config.local.php (ignoré par Git). Ne jamais publier les identifiants.
return [
 'TECHSHOP_DSN'=>'mysql:host=127.0.0.1;port=3306;dbname=techshop_php;charset=utf8mb4',
 'TECHSHOP_DB_USER'=>'root',
 'TECHSHOP_DB_PASSWORD'=>'',
 'TECHSHOP_MAIL_TRANSPORT'=>'local', // local (aperçu), smtp ou mail
 'TECHSHOP_MAIL_FROM'=>'boutique@example.com',
 'TECHSHOP_SMTP_HOST'=>'smtp.example.com',
 'TECHSHOP_SMTP_PORT'=>587,
 'TECHSHOP_SMTP_SECURITY'=>'tls',
 'TECHSHOP_SMTP_USER'=>'',
 'TECHSHOP_SMTP_PASSWORD'=>'',
];
