<?php
// Entry point - redirect to dashboard if logged in, login if not
include 'functions.php';
startSession();
if (currentUser()) {
    redirect('dashboard.php');
} else {
    redirect('login.php');
}
