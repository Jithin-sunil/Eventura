<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$districtId = isset($_POST['sel_district']) ? $_POST['sel_district'] : "";
$placeId = isset($_POST['sel_place']) ? $_POST['sel_place'] : "";
$managementtypeId = isset($_POST['sel_managementtype']) ? $_POST['sel_managementtype'] : "";

$selQry = "SELECT * 
           FROM tbl_eventmanagement e
           INNER JOIN tbl_place p ON e.place_id = p.place_id
           INNER JOIN tbl_district d ON p.district_id = d.district_id
           INNER JOIN tbl_managementtype m ON e.managementtype_id = m.managementtype_id
           WHERE e.eventmanagement_status = 1";

if ($districtId != "") $selQry .= " AND d.district_id = '".$districtId."'";
if ($placeId != "") $selQry .= " AND p.place_id = '".$placeId."'";
if ($managementtypeId != "") $selQry .= " AND m.managementtype_id = '".$managementtypeId."'";
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Event Management Companies</h1>

    <div class="card mb-5 shadow-sm">
        <div class="card-body">
            <form method="post" action="">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="sel_district" class="form-label">District</label>
                        <select name="sel_district" id="sel_district" class="form-select" onchange="getPlace(this.value)" required>
                            <option value="">---Select---</option>
                            <?php
                            $districtQry = "SELECT * FROM tbl_district";
                            $districtRow = $Con->query($districtQry);
                            while ($districtData = $districtRow->fetch_assoc()) {
                                $selected = ($districtData['district_id'] == $districtId) ? 'selected' : '';
                            ?>
                            <option value="<?php echo $districtData['district_id']; ?>" <?php echo $selected; ?>>
                                <?php echo $districtData['district_name']; ?>
                            </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="sel_place" class="form-label">Place</label>
                        <select name="sel_place" id="sel_place" class="form-select" required>
                            <option value="">---Select---</option>
                            <?php
                            if ($districtId != "" && $placeId != "") {
                                $placeQry = "SELECT * FROM tbl_place WHERE district_id = '$districtId'";
                                $placeRow = $Con->query($placeQry);
                                while ($placeData = $placeRow->fetch_assoc()) {
                                    $selected = ($placeData['place_id'] == $placeId) ? 'selected' : '';
                            ?>
                            <option value="<?php echo $placeData['place_id']; ?>" <?php echo $selected; ?>>
                                <?php echo $placeData['place_name']; ?>
                            </option>
                            <?php
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="sel_managementtype" class="form-label">Management Type</label>
                        <select name="sel_managementtype" id="sel_managementtype" class="form-select" required>
                            <option value="">---Select---</option>
                            <?php
                            $typeQry = "SELECT * FROM tbl_managementtype";
                            $typeRow = $Con->query($typeQry);
                            while ($typeData = $typeRow->fetch_assoc()) {
                                $selected = ($typeData['managementtype_id'] == $managementtypeId) ? 'selected' : '';
                            ?>
                            <option value="<?php echo $typeData['managementtype_id']; ?>" <?php echo $selected; ?>>
                                <?php echo $typeData['managementtype_name']; ?>
                            </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-12 text-center">
                        <button type="submit" name="btn_filter" class="btn btn-primary">Filter</button>
                        <button type="reset" class="btn btn-secondary" onclick="window.location='ViewEventManagements.php'">Clear</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php
        $i = 0;
        $row = $Con->query($selQry);
        if ($row && $row->num_rows > 0) {
            while ($data = $row->fetch_assoc()) {
                $i++;
                $ratingData = $Con->query("SELECT AVG(rating_data) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE eventmanagement_id = '".$data['eventmanagement_id']."'")->fetch_assoc();
                $average_rating = ($ratingData['count_rate'] > 0) ? $ratingData['avg_rate'] : 0;
                $total_review = ($ratingData['count_rate'] > 0) ? $ratingData['count_rate'] : 0;
        ?>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $data['eventmanagement_name']; ?></h5>
                    <p class="card-text">
                        <strong>Email:</strong> <?php echo $data['eventmanagement_email']; ?><br>
                        <strong>Contact:</strong> <?php echo $data['eventmanagement_contact']; ?><br>
                        <strong>Address:</strong> <?php echo $data['eventmanagement_address']; ?><br>
                        <strong>Place:</strong> <?php echo $data['place_name']; ?><br>
                        <strong>Management Type:</strong> <?php echo $data['managementtype_name']; ?>
                    </p>
                    <div class="text-center mb-3">
                        <?php
                        $full_stars = floor($average_rating);
                        $decimal_part = $average_rating - $full_stars;
                        for ($s = 1; $s <= 5; $s++) {
                            if ($s <= $full_stars) {
                                echo '<i class="fas fa-star" style="color:#FFC107"></i>';
                            } else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) {
                                echo '<i class="fas fa-star-half-alt" style="color:#FFC107"></i>';
                            } else {
                                echo '<i class="far fa-star" style="color:#999"></i>';
                            }
                        }
                        ?>
                        <div style="font-size:12px; color:#555;"><?php echo number_format($average_rating,1).' ('.$total_review.' reviews)'; ?></div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="ViewEventManagementDetails.php?Eid=<?php echo $data['eventmanagement_id']; ?>" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
        <?php
            }
        } else {
        ?>
        <div class="col-12">
            <div class="card h-100">
                <div class="card-body text-center">
                    <p class="card-text">No Event Management Companies Found</p>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getPlace(did) {
    $.ajax({
        url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
        success: function(result) {
            $("#sel_place").html(result);
            if ("<?php echo $placeId; ?>" !== "") {
                $("#sel_place").val("<?php echo $placeId; ?>");
            }
        }
    });
}
</script>

<?php
include("Footer.php");
?>