<?php
include('Header.php');
include('../Assets/Connection/Connection.php');

// Fetch counts - Adapted for Eventura DB
$userCount     = $Con->query("SELECT COUNT(*) as c FROM tbl_user")->fetch_assoc()['c'];
$sellerCount   = $Con->query("SELECT COUNT(*) as c FROM tbl_eventmanagement WHERE eventmanagement_status=1")->fetch_assoc()['c']; // Only active sellers
$pkgCount = $Con->query("SELECT COUNT(*) as c FROM tbl_packagebooking")->fetch_assoc()['c'];
$custCount = $Con->query("SELECT COUNT(*) as c FROM tbl_custombooking")->fetch_assoc()['c'];
$bookingCount = $pkgCount + $custCount;

// Total amount for completed bookings (assuming status 3 for package completed, 5 for custom based on sample data)
$pkgResult = $Con->query("SELECT IFNULL(SUM(packagebooking_amount),0) as amt FROM tbl_packagebooking WHERE packagebooking_status=3")->fetch_assoc();
$pkgAmt = isset($pkgResult['amt']) ? $pkgResult['amt'] : 0;

$custResult = $Con->query("SELECT IFNULL(SUM(custombooking_amount),0) as amt FROM tbl_custombooking WHERE custombooking_status=5")->fetch_assoc();
$custAmt = isset($custResult['amt']) ? $custResult['amt'] : 0;

$totalAmount = $pkgAmt + $custAmt;
?>

<div class="row">
  <!-- Users -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-primary text-white rounded-circle p-3 me-3">
          <i class="ti ti-users fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Users</h6>
          <h4 class="fw-bold mb-0"><?php echo $userCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Sellers (Event Management) -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-success text-white rounded-circle p-3 me-3">
          <i class="ti ti-briefcase fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Sellers</h6>
          <h4 class="fw-bold mb-0"><?php echo $sellerCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Bookings -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-warning text-white rounded-circle p-3 me-3">
          <i class="ti ti-calendar-event fs-4"></i> <!-- Changed icon for events -->
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Bookings</h6>
          <h4 class="fw-bold mb-0"><?php echo $bookingCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Transactions -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-danger text-white rounded-circle p-3 me-3">
          <i class="ti ti-currency-rupee fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Transactions</h6>
          <h4 class="fw-bold mb-0">₹<?php echo number_format($totalAmount, 2); ?></h4>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Recent Services (Packages) -->
  <div class="col-lg-12">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Recent Services</h5>
        <div class="row">
          <?php
          $services = $Con->query("SELECT p.*, em.eventmanagement_name as provider_name, e.event_name 
                                   FROM tbl_package p 
                                   LEFT JOIN tbl_eventmanagement em ON p.eventmanagement_id=em.eventmanagement_id
                                   LEFT JOIN tbl_event e ON em.event_id=e.event_id
                                   ORDER BY p.package_id DESC LIMIT 4");
          if ($services->num_rows > 0) {
            while($row = $services->fetch_assoc()) {
          ?>
          <div class="col-sm-6 col-xl-3">
            <div class="card overflow-hidden rounded-2">
              <div class="position-relative">
                <?php 
                $galQ = $Con->query("SELECT gallery_file FROM tbl_gallery WHERE package_id = {$row['package_id']} LIMIT 1");
                $gal = $galQ->fetch_assoc();
                $img = isset($gal['gallery_file']) && $gal['gallery_file'] ? $gal['gallery_file'] : 'default-service.jpg';
                ?>
                <img src="../Assets/files/gallery/<?php echo htmlspecialchars($img); ?>" 
                     class="card-img-top rounded-0" 
                     alt="<?php echo htmlspecialchars($row['package_name']); ?>"
                     style="height: 200px; object-fit: cover;">
              </div>
              <div class="card-body pt-3 p-4">
                <h6 class="fw-semibold fs-4"><?php echo htmlspecialchars($row['package_name']); ?></h6>
                <p class="mb-1">Provider: <?php echo htmlspecialchars($row['provider_name']); ?></p>
                <p class="mb-1">Event Type: <?php echo htmlspecialchars($row['event_name'] ?? 'General'); ?></p>
                <div class="d-flex justify-content-between align-items-center">
                  <h6 class="fw-semibold fs-4 mb-0 text-primary">₹<?php echo number_format($row['package_rate'], 2); ?></h6>
                  <span class="badge bg-primary">
                    Premium
                  </span>
                </div>
              </div>
            </div>
          </div>
          <?php 
            }
          } else { 
          ?>
          <div class="col-12">
            <p class="text-center text-muted">No services available yet.</p>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Recent Bookings -->
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Recent Bookings</h5>
        <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle">
            <thead class="text-dark fs-4">
              <tr>
                <th>ID</th>
                <th>User</th>
                <th>Service/Event</th>
                <th>Amount</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              // Combined query for both booking types
              $qry = $Con->query("
                (SELECT pb.packagebooking_id as booking_id, 'Package' as type, u.user_name, CONCAT(p.package_name, ' - ', e.event_name) as service_name, 
                 pb.packagebooking_amount as booking_amount, pb.packagebooking_status as booking_status, pb.packagebooking_fordate as for_date
                 FROM tbl_packagebooking pb 
                 INNER JOIN tbl_user u ON pb.user_id=u.user_id 
                 INNER JOIN tbl_package p ON pb.package_id=p.package_id
                 LEFT JOIN tbl_event e ON pb.event_id=e.event_id
                 ORDER BY pb.packagebooking_id DESC LIMIT 5)
                UNION ALL
                (SELECT cb.custombooking_id, 'Custom' as type, u.user_name, CONCAT(cb.custombooking_description, ' - ', e.event_name) as service_name, 
                 cb.custombooking_amount, cb.custombooking_status, cb.custombooking_fordate
                 FROM tbl_custombooking cb
                 INNER JOIN tbl_user u ON cb.user_id=u.user_id
                 LEFT JOIN tbl_event e ON cb.event_id=e.event_id
                 ORDER BY cb.custombooking_id DESC LIMIT 5)
                ORDER BY for_date DESC, booking_id DESC LIMIT 10
              ");
              if ($qry->num_rows > 0) {
                while($r = $qry->fetch_assoc()) {
                  $status = '';
                  $statusClass = '';
                  if ($r['type'] == 'Package') {
                    $status = ($r['booking_status']==3) ? 'Completed' : (($r['booking_status']==0) ? 'Pending' : 'Processing');
                    $statusClass = ($status=='Completed') ? 'success' : (($status=='Pending') ? 'warning' : 'info');
                  } else {
                    $status = ($r['booking_status']==5) ? 'Completed' : (($r['booking_status']==0) ? 'Pending' : 'Processing');
                    $statusClass = ($status=='Completed') ? 'success' : (($status=='Pending') ? 'warning' : 'info');
                  }
              ?>
              <tr>
                <td><?php echo $r['booking_id']; ?></td>
                <td><?php echo htmlspecialchars($r['user_name']); ?></td>
                <td><?php echo htmlspecialchars($r['service_name']); ?></td>
                <td>₹<?php echo number_format($r['booking_amount'], 2); ?></td>
                <td>
                  <span class="badge bg-<?php echo $statusClass; ?>">
                    <?php echo $status; ?>
                  </span>
                </td>
              </tr>
              <?php 
                }
              } else { 
              ?>
              <tr>
                <td colspan="5" class="text-center text-muted">No bookings yet.</td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Latest Complaints -->
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Latest Complaints</h5>
        <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle">
            <thead class="text-dark fs-4">
              <tr>
                <th>ID</th>
                <th>User</th>
                <th>Title</th>
                <th>Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $complaints = $Con->query("SELECT c.*, u.user_name 
                                         FROM tbl_complaint c 
                                         LEFT JOIN tbl_user u ON c.user_id=u.user_id 
                                         ORDER BY c.complaint_id DESC LIMIT 5");
              if ($complaints->num_rows > 0) {
                while($c = $complaints->fetch_assoc()) {
                  $status = ($c['complaint_status'] == 1) ? "Resolved" : "Pending";
                  $statusClass = ($status == "Resolved") ? "success" : "warning";
              ?>
              <tr>
                <td><?php echo $c['complaint_id']; ?></td>
                <td><?php echo htmlspecialchars($c['user_name'] ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($c['complaint_title']); ?></td>
                <td><?php echo date('Y-m-d', strtotime($c['complaint_date'])); ?></td>
                <td>
                  <span class="badge bg-<?php echo $statusClass; ?>">
                    <?php echo $status; ?>
                  </span>
                </td>
              </tr>
              <?php 
                }
              } else { 
              ?>
              <tr>
                <td colspan="5" class="text-center text-muted">No complaints yet.</td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
include('Footer.php');
?>