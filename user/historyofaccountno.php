<?php
include('..\user\afteruserlogin.php');

$email = $_SESSION['email'];

// Retrieve the account number of the logged-in user
$sql = "SELECT account_no FROM `login` WHERE email = '$email'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($query);
$account_no = $row['account_no'];

// Select transactions from money_transer_accountno table matching the account number
$selectquery = "SELECT * FROM `money_transer_accountno` WHERE sender_account_no = '$account_no'";
$query = mysqli_query($con, $selectquery);

?>

<div class="main_content">
    <h4 class="para"> History</h4> <br> <hr>

    <table id="example">
        <thead>
            <tr>
                <th scope="col">transaction_id</th>
                <th scope="col">account_no</th>
                <th scope="col">sender_account_no</th>
                <th scope="col">transaction_time</th>
                <th scope="col">amount</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($result = mysqli_fetch_assoc($query)) {
            ?>
                <tr>
                    <td><?php echo $result['transaction_id']; ?></td>
                    <td><?php echo $result['account_no']; ?></td>
                    <td><?php echo $result['sender_account_no']; ?></td>
                    <td><?php echo $result['transaction_time']; ?></td>
                    <td><?php echo $result['amount']; ?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>
