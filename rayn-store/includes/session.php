<?php
$sessionDirectory = getenv('RAYN_SESSION_DIR');
if ($sessionDirectory) {
    session_save_path($sessionDirectory);
}
session_start();
