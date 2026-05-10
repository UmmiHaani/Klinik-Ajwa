<?php
/**
 * Database connection for Klinik Ajwa (included by all pages).
 * Configure host, user, password, and database name if your MySQL setup differs.
 */
// Use 127.0.0.1 to connect via TCP (avoids missing MySQL socket on some macOS setups).
$connect = mysqli_connect('127.0.0.1', 'root', '', 'klinik_ajwa');

if (!$connect) {
    die('ERROR: ' . mysqli_connect_error());
}
