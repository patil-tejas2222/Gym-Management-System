<?php
// 1. Browser cache ko puri tarah khatam karne ke headers
// Ye headers browser ko order dete hain ki back button dabane par purana page na dikhaye
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Purani date taaki cache expire ho jaye

session_start(); 

// 2. Saare session variables ko clear karein
session_unset(); 

// 3. Agar browser mein session cookie bachi hai toh use bhi expire karein
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 42000, '/');
}

// 4. Session ko puri tarah server se khatam karein
session_destroy(); 

// 5. Wapas sign-in page par bhej dein
header("Location: sign-in.php"); 
exit();
?>