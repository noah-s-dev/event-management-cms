<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT e.id, e.title, e.event_date, e.event_time, e.location, e.description, c.name AS category, e.price FROM events e LEFT JOIN categories c ON e.category_id = c.id WHERE e.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php
    include 'header.php';
    ?>
    <h2 class="mb-4">Your Events</h2>
    <a href="add_event.php" class="btn btn-success mb-4">Add New Event</a>
    <div class="row">
        <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"> <?php echo $row['title']; ?> </h5>
                    <p class="card-text"><strong>Date:</strong> <?php echo $row['event_date']; ?><br>
                    <strong>Time:</strong> <?php echo $row['event_time']; ?><br>
                    <strong>Location:</strong> <?php echo $row['location']; ?><br>
                    <strong>Category:</strong> <?php echo $row['category'] ?? 'None'; ?><br>
                    <strong>Price:</strong> $<?php echo number_format($row['price'] ?? 0, 2); ?><br>
                    </p>
                    <p class="card-text"> <?php echo $row['description']; ?> </p>
                    <a href="edit_event.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Edit</a>
                    <a href="delete_event.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <a href="logout.php" class="btn btn-secondary">Logout</a>
    <?php
    include 'footer.php';
    ?>
</body>
</html>
<?php $stmt->close(); ?> 