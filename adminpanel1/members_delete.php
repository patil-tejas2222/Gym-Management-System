<?php
include 'conn.php';

if (isset($_GET["id"])) {
    $memberid = mysqli_real_escape_string($connection, $_GET["id"]);

    // 1. Pehle database se image ka naam nikaalte hain
    $fetch_sql = "SELECT image FROM members WHERE id = $memberid";
    $fetch_result = mysqli_query($connection, $fetch_sql);
    $row = mysqli_fetch_assoc($fetch_result);
    
    if ($row) {
        $imageName = $row['image'];

        // --- PATH SETUP ---
        $pathAdmin = "uploads/" . $imageName;
        $pathMember = "C:/wamp64/www/memberspanel1/assets/img/" . $imageName;

        // 2. Folder se image delete karte hain (agar exist karti hai)
        if (!empty($imageName)) {
            if (file_exists($pathAdmin)) {
                unlink($pathAdmin);
            }
            if (file_exists($pathMember)) {
                unlink($pathMember);
            }
        }

        // 3. Ab database se record delete karte hain
        $sql = "DELETE FROM members WHERE id = $memberid";
        $result = mysqli_query($connection, $sql);

        if ($result) {
            echo "<script>
                alert('Member and their profile images deleted successfully!');
                window.location.href='members_view.php';
            </script>";
        } else {
            echo "Error deleting record: " . mysqli_error($connection);
        }
    } else {
        echo "<script>alert('Member not found!'); window.location.href='members_view.php';</script>";
    }
}
?>