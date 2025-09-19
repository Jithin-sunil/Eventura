<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">User List</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>SI No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>District</th>
                    <th>Place</th>
                    <th>Photo</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_user u 
                           INNER JOIN tbl_place p ON u.place_id = p.place_id 
                           INNER JOIN tbl_district d ON p.district_id = d.district_id";
                $row = $Con->query($selQry);
                while ($data = $row->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $data['user_name'] ?></td>
                    <td><?php echo $data['user_email'] ?></td>
                    <td><?php echo $data['user_contact'] ?></td>
                    <td><?php echo $data['user_address'] ?></td>
                    <td><?php echo $data['district_name'] ?></td>
                    <td><?php echo $data['place_name'] ?></td>
                    <td>
                        <img src="../Assets/Files/User/Photo/<?php echo $data['user_photo'] ?>" 
                             width="120" height="140" class="img-thumbnail" />
                    </td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("Footer.php"); ?>
