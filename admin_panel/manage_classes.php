<?php
// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "_sms";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Generate unique ID
function generateClassID($conn) {
    $id = 'CLS' . rand(1000, 9999);
    $result = $conn->query("SELECT id FROM classes WHERE id = '$id'");
    return ($result->num_rows > 0) ? generateClassID($conn) : $id;
}

$message = "";

// Add Class
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_class'])) {
    $id = generateClassID($conn);
    $class_name = $conn->real_escape_string($_POST['class_name']);
    $section = $conn->real_escape_string($_POST['section']);

    // Validate section (only letters allowed)
    if (!preg_match('/^[A-Za-z]+$/', $section)) {
        $message = "Section must contain only letters!";
    } else {
        $section = strtoupper($section); // Convert to uppercase
        $sql = "INSERT INTO classes (id, class_name, section) VALUES ('$id', '$class_name', '$section')";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "Class added successfully!";
            header("Location: manage_classes.php"); // Redirect to avoid form resubmission
            exit();
        }
    }
}

// Update Class
if (isset($_POST['update_class'])) {
    $id = $_POST['id'];
    $class_name = $conn->real_escape_string($_POST['class_name']);
    $section = $conn->real_escape_string($_POST['section']);

    // Validate section (only letters allowed)
    if (!preg_match('/^[A-Za-z]+$/', $section)) {
        $message = "Section must contain only letters!";
    } else {
        $section = strtoupper($section); // Convert to uppercase
        $sql = "UPDATE classes SET class_name='$class_name', section='$section' WHERE id='$id'";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "Class updated successfully!";
            header("Location: manage_classes.php"); // Redirect to avoid form resubmission
            exit();
        }
    }
}

// Delete Class
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM classes WHERE id='$id'");
    $_SESSION['message'] = "Class deleted successfully!";
    header("Location: manage_classes.php"); // Redirect to avoid form resubmission
    exit();
}

// Fetch classes from the database
$classes = $conn->query("SELECT * FROM classes ORDER BY created_at DESC");

// Check for a message in the session
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']); // Clear the message after displaying it
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Classes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        /* Light Mode Styles */
        body { 
            background-color: #f4f6f9; 
            transition: background 0.3s, color 0.3s; 
        }
        .container { 
            margin-top: 20px; 
            background: white; 
            padding: 20px; 
            border-radius: 10px; 
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); 
            transition: 0.3s;
        }
        .styled-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        .styled-table th, .styled-table td { 
            border: 2px solid #000; 
            padding: 10px; 
            text-align: center; 
        }
        .styled-table th { 
            background: #007bff; 
            color: white; 
        }
        .btn { 
            border-radius: 5px; 
            margin: 5px;
        }
        .btn-add { background: #28a745; color: white; }
        .btn-update { background: #007bff; color: white; }
        .btn-delete { background: #dc3545; color: white; }

        /* Dark Mode Styles */
        .dark-mode { 
            background: #1e1e1e; 
            color: white; 
        }
        .dark-mode .container { 
            background: #2b2b2b; 
            color: white; 
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
        }
        .dark-mode .styled-table th { 
            background: #444; 
        }
        .dark-mode .btn-secondary { 
            background: #666; 
        }
    </style>
</head>
<body>

<!-- Include Header -->
<?php include('partials/_header.php'); ?>

<!-- Include Sidebar -->
<?php include('partials/_sidebar.php'); ?>

<!-- Main Content -->
<div class="content">
    <!-- Include Navbar -->
    <?php include("partials/_navbar.php"); ?>

    <div class="container">
        <h2 class="text-center">Manage Classes</h2>

        <!-- Dark Mode Toggle -->
        <div class="text-end">
            <button onclick="toggleDarkMode()" class="btn btn-secondary">🌙 Toggle Dark Mode</button>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success text-center">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Add Class Form -->
        <h4>Add New Class</h4>
        <form method="POST" id="addForm" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="class_name" class="form-control" placeholder="Class Name" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="section" class="form-control" placeholder="Section" oninput="validateSection(this)" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" name="add_class" class="btn btn-add w-100">➕ Add Class</button>
                </div>
            </div>
        </form>

        <!-- Update Class Form -->
        <h4>Update Class</h4>
        <form method="POST" id="updateForm">
            <div class="row">
                <input type="hidden" name="id" id="edit_id">
                <div class="col-md-4">
                    <input type="text" name="class_name" id="edit_class_name" class="form-control" placeholder="Class Name" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="section" id="edit_section" class="form-control" placeholder="Section" oninput="validateSection(this)" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" name="update_class" class="btn btn-update w-100">✏️ Update</button>
                </div>
            </div>
        </form>

        <!-- Class List Table -->
        <h4>Class List</h4>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Class Name</th>
                    <th>Section</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $classes->fetch_assoc()): ?>
                <tr id="row-<?php echo $row['id']; ?>">
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['class_name']; ?></td>
                    <td><?php echo $row['section']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <button class="btn btn-update" onclick="editClass('<?php echo $row['id']; ?>', '<?php echo $row['class_name']; ?>', '<?php echo $row['section']; ?>')">✏️ Edit</button>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-delete">🗑 Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Include Footer -->
<?php include('partials/_footer.php'); ?>

<script>
    // Validate and convert section input to uppercase
    function validateSection(input) {
        // Remove any non-letter characters
        input.value = input.value.replace(/[^a-zA-Z]/g, '');

        // Convert to uppercase
        input.value = input.value.toUpperCase();
    }

    // Edit Class Function
    function editClass(id, name, section) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_class_name').value = name;
        document.getElementById('edit_section').value = section;

        // Highlight selected row
        document.querySelectorAll("tr").forEach(row => row.style.background = "");
        document.getElementById("row-" + id).style.background = "lightgray";
    }

    // Dark Mode Toggle with LocalStorage
    function toggleDarkMode() {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('darkMode', document.body.classList.contains('dark-mode') ? 'enabled' : 'disabled');
    }

    // Load Dark Mode Preference
    window.onload = () => {
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.body.classList.add('dark-mode');
        }
    };

    // Auto-remove messages after 3 seconds
    setTimeout(() => {
        document.querySelector('.alert')?.remove();
        document.getElementById('addForm').reset();
    }, 3000);
</script>

</body>
</html>