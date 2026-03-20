<?php
include 'db_connect.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hakikisha admin ame-login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

/* -------------------------
   ADD OFFICER
-------------------------- */
if (isset($_POST['add_officer'])) {
    $full_name     = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $username      = mysqli_real_escape_string($conn, trim($_POST['username']));
    $phone         = mysqli_real_escape_string($conn, trim($_POST['phone_number']));
    $password_raw  = $_POST['password'];
    $department_id = intval($_POST['department_id']);
    $role = "department_officers";

    if ($full_name == "" || $username == "" || $phone == "" || $password_raw == "" || $department_id == 0) {
        $message = "❌ Please fill all required fields.";
    } else {

        // Check kama username ipo
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username='$username' LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $message = "❌ Username already exists.";
        } else {
            $password = password_hash($password_raw, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (full_name, username, phone_number, password, role, department_id) 
                    VALUES ('$full_name', '$username', '$phone', '$password', '$role', '$department_id')";
            if (mysqli_query($conn, $sql)) {
                $message = "✅ Officer added successfully!";
            } else {
                $message = "❌ Error: " . mysqli_error($conn);
            }
        }
    }
}

/* -------------------------
   UPDATE OFFICER
-------------------------- */
if (isset($_POST['update_officer'])) {
    $id            = intval($_POST['id']);
    $full_name     = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $username      = mysqli_real_escape_string($conn, trim($_POST['username']));
    $phone         = mysqli_real_escape_string($conn, trim($_POST['phone_number']));
    $department_id = intval($_POST['department_id']);
    $password_raw  = $_POST['password'];

    if ($full_name == "" || $username == "" || $phone == "" || $department_id == 0) {
        $message = "❌ Please fill all required fields.";
    } else {

        // Check username unique
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username='$username' AND id<>$id LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $message = "❌ Username already in use by another user.";
        } else {
            if ($password_raw != "") {
                $password = password_hash($password_raw, PASSWORD_DEFAULT);

                $sql = "UPDATE users 
                        SET full_name='$full_name', username='$username', phone_number='$phone', 
                            password='$password', department_id='$department_id'
                        WHERE id='$id' AND role='department_officers'";
            } else {
                $sql = "UPDATE users 
                        SET full_name='$full_name', username='$username', phone_number='$phone', 
                            department_id='$department_id'
                        WHERE id='$id' AND role='department_officers'";
            }

            if (mysqli_query($conn, $sql)) {
                $message = "✅ Officer updated successfully!";
            } else {
                $message = "❌ Error: " . mysqli_error($conn);
            }
        }
    }
}

/* -------------------------
   DELETE OFFICER
-------------------------- */
if (isset($_POST['delete_officer'])) {
    $officer_id = intval($_POST['officer_id']);

    $sql = "DELETE FROM users WHERE id='$officer_id' AND role='department_officers'";
    if (mysqli_query($conn, $sql)) {
        $message = "✅ Officer deleted successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

/* -------------------------
   FILTER & SEARCH
-------------------------- */
$search_text       = isset($_GET['q']) ? mysqli_real_escape_string($conn, trim($_GET['q'])) : "";
$filter_department = isset($_GET['department']) ? intval($_GET['department']) : 0;

$where = "WHERE u.role='department_officers'";

if ($search_text != "") {
    $where .= " AND (u.full_name LIKE '%$search_text%' 
                OR u.username LIKE '%$search_text%'
                OR u.phone_number LIKE '%$search_text%')";
}

if ($filter_department > 0) {
    $where .= " AND u.department_id = $filter_department";
}

/* -------------------------
   FETCH DEPARTMENTS
-------------------------- */
$departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY department_name ASC");

/* -------------------------
   FETCH OFFICERS
-------------------------- */
$officers_sql = "
    SELECT u.id, u.full_name, u.username, u.phone_number, 
           u.department_id, d.department_name 
    FROM users u
    LEFT JOIN departments d ON u.department_id = d.id
    $where
    ORDER BY d.department_name ASC, u.full_name ASC
";
$officers = mysqli_query($conn, $officers_sql);

include 'header.php';
?>

<h2>Manage Department Officers</h2>
<?php if ($message != "") { ?>
    <p class="message"><?php echo $message; ?></p>
<?php } ?>

<!-- FILTER & SEARCH FORM -->
<form method="GET" style="margin-bottom:20px; display:flex; gap:10px; flex-wrap:wrap;">
    <input type="text" name="q" value="<?php echo htmlspecialchars($search_text); ?>" placeholder="Search name, username or phone">

    <select name="department" onchange="this.form.submit()">
        <option value="0">-- All Departments --</option>
        <?php 
        mysqli_data_seek($departments, 0);
        while ($dept = mysqli_fetch_assoc($departments)) { ?>
            <option value="<?php echo $dept['id']; ?>"
                <?php if ($filter_department == $dept['id']) echo "selected"; ?>>
                <?php echo htmlspecialchars($dept['department_name']); ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Filter</button>
</form>

<!-- ADD OFFICER FORM -->
<div class="form-container">
    <form method="POST" class="form-box">
        <h3>Add Department Officer</h3>

        <label>Full Name:</label>
        <input type="text" name="full_name" required>

        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Phone Number:</label>
        <input type="text" name="phone_number" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Role:</label>
        <select name="role" disabled>
            <option value="department_officers" selected>Department Officer</option>
        </select>
        <input type="hidden" name="role" value="department_officers">

        <label>Department:</label>
        <select name="department_id" required>
            <option value="">-- Select Department --</option>
            <?php 
            mysqli_data_seek($departments, 0);
            while ($dept = mysqli_fetch_assoc($departments)) { ?>
                <option value="<?php echo $dept['id']; ?>">
                    <?php echo htmlspecialchars($dept['department_name']); ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit" name="add_officer">Add Officer ▶</button>
    </form>
</div>

<!-- OFFICERS TABLE -->
<table border="1" cellspacing="0" cellpadding="6" style="width:100%; border-collapse:collapse;">
    <tr style="background:#f0f0f0;">
        <th>ID</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Phone</th>
        <th>Role</th>
        <th>Department</th>
        <th>Actions</th>
    </tr>

    <?php if ($officers && mysqli_num_rows($officers) > 0) { ?>
        <?php while ($off = mysqli_fetch_assoc($officers)) { ?>
            <tr>
                <td><?php echo $off['id']; ?></td>
                <td><?php echo htmlspecialchars($off['full_name']); ?></td>
                <td><?php echo htmlspecialchars($off['username']); ?></td>
                <td><?php echo htmlspecialchars($off['phone_number']); ?></td>
                <td>department_officer</td>
                <td><?php echo htmlspecialchars($off['department_name']); ?></td>

                <td>
                    <!-- EDIT BUTTON -->
                    <button type="button"
                        onclick="openEditForm(
                            '<?php echo $off['id']; ?>',
                            '<?php echo htmlspecialchars($off['full_name'], ENT_QUOTES); ?>',
                            '<?php echo htmlspecialchars($off['username'], ENT_QUOTES); ?>',
                            '<?php echo htmlspecialchars($off['phone_number'], ENT_QUOTES); ?>',
                            '<?php echo $off['department_id']; ?>'
                        )">
                        Edit
                    </button>

                    <!-- DELETE BUTTON -->
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this officer?');">
                        <input type="hidden" name="officer_id" value="<?php echo $off['id']; ?>">
                        <button type="submit" name="delete_officer" style="background:red; color:white;">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr><td colspan="7" style="text-align:center;">No officers found.</td></tr>
    <?php } ?>
</table>

<!-- EDIT FORM -->
<div id="editForm" style="display:none; background:#f8f8f8; padding:15px; margin-top:20px; border:1px solid #ccc;">
    <h3>Edit Department Officer</h3>
    <form method="POST">

        <input type="hidden" name="id" id="edit_id">

        <label>Full Name:</label>
        <input type="text" name="full_name" id="edit_full_name" required>

        <label>Username:</label>
        <input type="text" name="username" id="edit_username" required>

        <label>Phone Number:</label>
        <input type="text" name="phone_number" id="edit_phone" required>

        <label>New Password (optional):</label>
        <input type="password" name="password" placeholder="Leave blank to keep current">

        <label>Role:</label>
        <input type="text" value="Department Officer" disabled>

        <label>Department:</label>
        <select name="department_id" id="edit_department">
            <?php
            mysqli_data_seek($departments, 0);
            while ($dept = mysqli_fetch_assoc($departments)) { ?>
                <option value="<?php echo $dept['id']; ?>">
                    <?php echo htmlspecialchars($dept['department_name']); ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit" name="update_officer">Save Changes</button>

        <button type="button" onclick="document.getElementById('editForm').style.display='none'">
            Cancel
        </button>
    </form>
</div>

<script>
function openEditForm(id, full_name, username, phone, department_id) {
    document.getElementById('editForm').style.display = 'block';
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_full_name').value = full_name;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_phone').value = phone;
    document.getElementById('edit_department').value = department_id;
    window.scrollTo({ top: document.getElementById('editForm').offsetTop - 20, behavior: 'smooth' });
}
</script>

<div style="text-align:center; margin:15px;">
    <a href="admin_dashboard.php" style="background:#003366; color:white; padding:8px 15px; border-radius:5px; text-decoration:none;">
        ⬅ Back to Dashboard
    </a>
</div>

<?php include 'footer.php'; ?>
