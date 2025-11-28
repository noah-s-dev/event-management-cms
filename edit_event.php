<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch event
$stmt = $conn->prepare("SELECT title, event_date, event_time, location, description, category_id, price FROM events WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();
$stmt->close();

if (!$event) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];
    $time = $_POST['time'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("UPDATE events SET title = ?, event_date = ?, event_time = ?, location = ?, description = ?, category_id = ?, price = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param('sssssidii', $title, $date, $time, $location, $description, $category_id, $price, $id, $user_id);

    if ($stmt->execute()) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
<?php
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Edit Event</h2>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form method="post" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Title:</label>
                    <input type="text" name="title" value="<?php echo $event['title']; ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date:</label>
                    <input type="date" name="date" value="<?php echo $event['event_date']; ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Time:</label>
                    <input type="time" name="time" value="<?php echo $event['event_time']; ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Location:</label>
                    <input type="text" name="location" value="<?php echo $event['location']; ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Price:</label>
                    <input type="number" name="price" value="<?php echo $event['price']; ?>" class="form-control" step="0.01" min="0" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Category:</label>
                    <select name="category_id" class="form-select">
                        <option value="">None</option>
                        <?php
                        // Fetch categories
                        $cat_stmt = $conn->prepare("SELECT id, name FROM categories");
                        $cat_stmt->execute();
                        $cat_result = $cat_stmt->get_result();
                        while ($cat = $cat_result->fetch_assoc()):
                        ?>
                        <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $event['category_id']) echo 'selected'; ?>>
                            <?php echo $cat['name']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label">Description:</label>
                    <textarea name="description" class="form-control"> <?php echo $event['description']; ?> </textarea>
                </div>
                <div class="col-6">
                    <button type="submit" class="btn btn-primary">Update Event</button>
                </div>
            </form>
        </div>
    </div>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    <?php $cat_stmt->close(); ?>
<?php
include 'footer.php';
?> 