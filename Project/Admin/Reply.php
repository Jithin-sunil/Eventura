<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
session_start();

$complaintId = $_GET['cid'];

if (isset($_POST['btn_submit'])) {
    $reply = $_POST['txt_reply'];
    if (empty($reply)) {
        echo "<script>alert('Reply cannot be empty');</script>";
    } else {
        $upQry = "UPDATE tbl_complaint SET complaint_reply = '$reply', complaint_status = 1 WHERE complaint_id = '$complaintId'";
        if ($Con->query($upQry)) {
            echo "<script>alert('Reply sent'); window.location='ViewComplaint.php';</script>";
        } else {
            echo "<script>alert('Failed to send reply'); window.location='Reply.php?cid=$complaintId';</script>";
        }
    }
}
?>

<style>
.container {
    width: 60%;
    margin: 30px auto;
    padding: 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
h3 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}
table {
    width: 100%;
    border-collapse: collapse;
}
table td {
    padding: 10px;
    vertical-align: top;
}
textarea {
    width: 100%;
    height: 120px;
    padding: 8px;
    border-radius: 5px;
    border: 1px solid #ccc;
    resize: vertical;
}
input[type="submit"] {
    padding: 8px 16px;
    border-radius: 5px;
    background-color: #28a745;
    color: #fff;
    border: none;
    cursor: pointer;
    margin-right: 10px;
}
input[type="submit"]:hover {
    background-color: #218838;
}
a {
    color: #007bff;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>

<div class="container">
    <h3>Reply to Complaint</h3>
    <form method="post">
        <table>
            <tr>
                <td>Your Reply</td>
                <td><textarea name="txt_reply" required></textarea></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="btn_submit" value="Submit Reply">
                    <a href="ViewComplaint.php">Back to Complaints</a>
                </td>
            </tr>
        </table>
    </form>
</div>

<?php include("Footer.php"); ?>
