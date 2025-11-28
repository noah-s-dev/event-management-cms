<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];
    $time = $_POST['time'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("INSERT INTO events (user_id, title, event_date, event_time, location, description, category_id, price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssii", $user_id, $title, $date, $time, $location, $description, $category_id, $price);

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
    <h2>Add New Event</h2>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form method="post" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Title:</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date:</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Time:</label>
                    <input type="time" name="time" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Location:</label>
                    <input type="text" name="location" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Price:</label>
                    <input type="number" name="price" class="form-control" step="0.01" min="0" value="0.00" required>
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
                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label">Description:</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>
                <div class="col-6">
                    <button type="submit" class="btn btn-primary">Add Event</button>
                </div>
            </form>
        </div>
    </div>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
<?php $cat_stmt->close(); ?>
<?php
include 'footer.php';
?> 