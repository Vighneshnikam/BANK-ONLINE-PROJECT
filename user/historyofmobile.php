<?php
include('../connection/connection.php');
include('..\user\afteruserlogin.php');

$email = $_SESSION['email'];

// Retrieve the user's account number using their email
$user_query = mysqli_query($con, "SELECT account_no FROM `login` WHERE email = '$email'");
$user_result = mysqli_fetch_assoc($user_query);
$user_account_no = $user_result['account_no'];

// Select all transfers related to the user's account number
$selectquery = "SELECT * FROM `mobilemoneytransfers` WHERE sender_account_id = '$user_account_no' OR recipient_mobile_number = '$user_account_no'";

$query = mysqli_query($con, $selectquery);

?>

<div class="main_content">
    <h4 class="para"> History</h4> <br> <hr>
    <table id="example">
        <thead>
            <tr>
                <th scope="col">transfer_date</th>
                <th scope="col">sender_name</th>
                <th scope="col">Transfer_id</th>
                <th scope="col">sender_account_id</th>
                <th scope="col">recipient_mobile_number</th>
                <th scope="col">recipient_name</th>
                <th scope="col">amount</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($result = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td><?php echo $result['transfer_date']; ?></td>
                    <td><?php echo $result['sender_name']; ?></td>
                    <td><?php echo $result['transfer_id']; ?></td>
                    <td><?php echo $result['sender_account_id']; ?></td>
                    <td><?php echo $result['recipient_mobile_number']; ?></td>
                    <td><?php echo $result['recipient_name']; ?></td>
                    <td><?php echo $result['amount']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
