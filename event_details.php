<?php
include 'config.php';
session_start();

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT e.title, e.event_date, e.event_time, e.location, e.description, c.name AS category, e.price FROM events e LEFT JOIN categories c ON e.category_id = c.id WHERE e.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
    $user_id = $_SESSION['user_id'];
    $quantity = $_POST['quantity'];
    $total_price = $quantity * $event['price'];
    $book_stmt = $conn->prepare("INSERT INTO bookings (event_id, user_id, quantity, total_price) VALUES (?, ?, ?, ?) ");
    $book_stmt->bind_param("iiid", $id, $user_id, $quantity, $total_price);
    if ($book_stmt->execute()) {
        $booking_success = true; // Set a flag for success message
    } else {
        echo "Error: " . $book_stmt->error;
    }
    $book_stmt->close();
}
?>
<?php
include 'header.php';
?>
<h2><?php echo $event['title']; ?></h2>
<?php if (isset($booking_success)): ?>
    <div class="alert alert-success">Booking successful!</div>
<?php endif; ?>
<div class="card">
    <div class="card-body">
        <p><strong>Date:</strong> <?php echo $event['event_date']; ?></p>
        <p><strong>Time:</strong> <?php echo $event['event_time']; ?></p>
        <p><strong>Location:</strong> <?php echo $event['location']; ?></p>
        <p><strong>Category:</strong> <?php echo $event['category'] ?? 'None'; ?></p>
        <p><strong>Price:</strong> $<?php echo number_format($event['price'], 2); ?></p>
        <p><?php echo $event['description']; ?></p>
        <?php if (isset($_SESSION['user_id'])): ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Quantity:</label>
                <input type="number" name="quantity" class="form-control" min="1" value="1" required>
            </div>
            <button type="submit" class="btn btn-primary">Book Now</button>
        </form>
        <?php else: ?>
        <a href="login.php" class="btn btn-primary">Login to Book</a>
        <?php endif; ?>
    </div>
</div>
<?php
include 'footer.php';
?> 