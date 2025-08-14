<?php
// Include database connection
include('../connection/connection.php');

// Check if account number is provided
if (isset($_POST['account_no'])) {
    $accountNo = $_POST['account_no'];

    // Prepare delete query
    $delete_query = "DELETE FROM login WHERE account_no = '$accountNo'";

    // Execute delete query
    if (mysqli_query($con, $delete_query)) {
        echo "User deleted successfully";
    } else {
        echo "Error deleting user";
    }
} else {
    echo "Account number not provided";
}
?>
