<?php
include 'config.php';
session_start();

$stmt = $conn->prepare("SELECT e.id, e.title, e.event_date, e.event_time, e.location, e.description, c.name AS category, e.price FROM events e LEFT JOIN categories c ON e.category_id = c.id ORDER BY e.event_date ASC");
$stmt->execute();
$result = $stmt->get_result();
?>

<?php
include 'header.php';
?>

<div class="jumbotron text-center bg-light py-5 mb-4">
    <h1 class="display-4">Discover Amazing Events</h1>
    <p class="lead">Book tickets for conferences, workshops, parties, and more!</p>
    <a class="btn btn-primary btn-lg" href="#events">Explore Events</a>
</div>
<h2 class="mb-4" id="events">Upcoming Events</h2>
<div class="row">
    <?php while ($row = $result->fetch_assoc()): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0"> <?php echo $row['title']; ?> </h5>
                <span class="badge bg-secondary"> <?php echo $row['category'] ?? 'None'; ?> </span>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Date:</strong> <?php echo $row['event_date']; ?></li>
                    <li class="list-group-item"><strong>Time:</strong> <?php echo $row['event_time']; ?></li>
                    <li class="list-group-item"><strong>Location:</strong> <?php echo $row['location']; ?></li>
                    <li class="list-group-item"><strong>Price:</strong> $<?php echo number_format($row['price'] ?? 0, 2); ?></li>
                </ul>
                <p class="card-text mt-3"> <?php echo $row['description']; ?> </p>
            </div>
            <div class="card-footer text-center">
                <a href="event_details.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Book Now</a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<div class="text-center mt-4 mb-4">
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="dashboard.php" class="btn btn-primary me-2">Go to Dashboard</a>
        <a href="logout.php" class="btn btn-secondary">Logout</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-primary me-2">Login</a>
        <a href="register.php" class="btn btn-secondary">Register</a>
    <?php endif; ?>
</div>

<?php
include 'footer.php';
?>
<?php $stmt->close(); ?> 