<?php
include 'config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT b.id, e.title, b.quantity, b.total_price, b.booking_date FROM bookings b JOIN events e ON b.event_id = e.id WHERE b.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<?php
include 'header.php';
?>
<h2 class="mb-4">My Bookings</h2>
<div class="row">
    <?php while ($row = $result->fetch_assoc()): ?>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"> <?php echo $row['title']; ?> </h5>
                <p><strong>Quantity:</strong> <?php echo $row['quantity']; ?></p>
                <p><strong>Total Price:</strong> $<?php echo number_format($row['total_price'], 2); ?></p>
                <p><strong>Booked on:</strong> <?php echo $row['booking_date']; ?></p>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php $stmt->close(); ?>
<?php
include 'footer.php';
?> 