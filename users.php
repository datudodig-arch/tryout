<?php
include 'config.php';
requireAdmin();

$database = new Database();
$db = $database->getConnection();

// Handle delete user
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $user_id = $_GET['id'];
    
    // Prevent deleting current user
    if ($user_id != $_SESSION['user_id']) {
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        header("Location: users.php?message=deleted");
        exit();
    }
}

// Add new user
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    try {
        $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$username, $hashed_password, $role]);
        header("Location: users.php?message=added");
        exit();
    } catch(PDOException $e) {
        $error = "Username already exists";
    }
}

// Handle password change - ADD THIS SECTION
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $user_id = $_POST['user_id'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($new_password !== $confirm_password) {
        $password_error = "Passwords do not match";
    } elseif (strlen($new_password) < 6) {
        $password_error = "Password must be at least 6 characters";
    } else {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $user_id]);
            header("Location: users.php?message=password_changed");
            exit();
        } catch(PDOException $e) {
            $password_error = "Error updating password";
        }
    }
}

// Fetch all users
$query = "SELECT id, username, role, created_at FROM users ORDER BY id";
$stmt = $db->prepare($query);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management - HR System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #374151;
        }
        
        .header {
            background-color: white;
            color: #374151;
            padding: 16px 24px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .logo {
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.5px;
            color: #111827;
        }
        
        .logo span {
            color: #6b7280;
            font-weight: 400;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .user-details {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            background-color: #f9fafb;
            color: #6b7280;
            border: 1px solid #e5e7eb;
        }
        
        .btn {
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 13px;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            border: 1px solid #e5e7eb;
        }
        
        .btn-primary {
            background-color: white;
            color: #374151;
            border: 1px solid #d1d5db;
        }
        
        .btn-primary:hover {
            background-color: #f9fafb;
            border-color: #9ca3af;
        }
        
        .btn-danger {
            background-color: white;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .btn-danger:hover {
            background-color: #fef2f2;
        }
        
        .btn-secondary {
            background-color: white;
            color: #6b7280;
            border: 1px solid #e5e7eb;
        }
        
        .btn-secondary:hover {
            background-color: #f9fafb;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 24px;
        }
        
        .page-title {
            color: #111827;
            font-size: 20px;
            margin-bottom: 24px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }
        
        .message {
            background-color: #f0fdf4;
            color: #166534;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 24px;
            border: 1px solid #bbf7d0;
            font-size: 14px;
        }
        
        .error {
            background-color: #fef2f2;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 24px;
            border: 1px solid #fecaca;
            font-size: 14px;
        }
        
        .form-section {
            background: white;
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid #e5e7eb;
        }
        
        .form-title {
            color: #111827;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .form-group {
            margin-bottom: 16px;
        }
        
        label {
            display: block;
            margin-bottom: 6px;
            color: #374151;
            font-weight: 500;
            font-size: 13px;
        }
        
        input[type="text"],
        input[type="password"],
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.2s;
            background-color: white;
            color: #374151;
        }
        
        input[type="text"]:focus,
        input[type="password"]:focus,
        select:focus {
            outline: none;
            border-color: #9ca3af;
            box-shadow: 0 0 0 3px rgba(156, 163, 175, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 16px;
        }
        
        .table-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background-color: #f9fafb;
            color: #374151;
            font-weight: 600;
            text-align: left;
            padding: 12px 16px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
        }
        
        tr:hover {
            background-color: #f9fafb;
        }
        
        .role-admin {
            background-color: #f3f4f6;
            color: #374151;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            border: 1px solid #e5e7eb;
        }
        
        .role-staff {
            background-color: #f3f4f6;
            color: #374151;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            border: 1px solid #e5e7eb;
        }
        
        .action-buttons-cell {
            display: flex;
            gap: 8px;
        }
        
        .empty-state {
            text-align: center;
            padding: 48px;
            color: #6b7280;
            font-size: 14px;
        }
        
        .current-user {
            color: #6b7280;
            font-size: 13px;
            font-style: italic;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 16px;
            }
            
            .form-section {
                padding: 20px;
            }
        }
        /* Modal styles - ADD THIS */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 100;
    align-items: center;
    justify-content: center;
}

.modal-content {
    background: white;
    border-radius: 8px;
    padding: 24px;
    width: 100%;
    max-width: 400px;
    border: 1px solid #e5e7eb;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.modal-title {
    color: #111827;
    font-size: 16px;
    font-weight: 600;
}

.close-btn {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    color: #6b7280;
}

.close-btn:hover {
    color: #374151;
}

.password-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

@media (max-width: 768px) {
    .modal-content {
        margin: 20px;
        padding: 20px;
    }
}
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">HR <span>System</span></div>
        <div class="user-info">
            <div class="user-details">
                <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)
            </div>
            <a href="index.php" class="btn btn-secondary">← Dashboard</a>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <h1 class="page-title">User Management</h1>
        
        <?php if (isset($_GET['message'])): ?>
    <div class="message">
        <?php 
        if ($_GET['message'] == 'added') echo "✓ User added successfully";
        if ($_GET['message'] == 'deleted') echo "✓ User deleted successfully";
        if ($_GET['message'] == 'password_changed') echo "✓ Password changed successfully"; // ADD THIS LINE
        ?>
    </div>
<?php endif; ?>

        <div class="form-section">
            <h2 class="form-title">Add New User</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="Enter username" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter password" required>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" required>
                            <option value="admin">Admin</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                </div>
                <button type="submit" name="add_user" class="btn btn-success">Add User</button>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Date Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td style="font-family: 'Monaco', 'Menlo', monospace; color: #6b7280;"><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td>
                            <span class="role-<?php echo $user['role']; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td style="color: #6b7280; font-size: 13px;"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <div class="action-buttons-cell">
                                <button type="button" class="btn btn-primary" onclick="openChangePasswordModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')">
                                    Change Password
                                </button>
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <a href="users.php?action=delete&id=<?php echo $user['id']; ?>" 
                                    class="btn btn-danger" 
                                    onclick="return confirm('Delete this user?')">Delete</a>
                                <?php else: ?>
                                    <span class="current-user">Current User</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
        <!-- Change Password Modal -->
    <div id="changePasswordModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Change Password</h3>
                <button type="button" class="close-btn" onclick="closeChangePasswordModal()">&times;</button>
            </div>
            <form method="POST" class="password-form">
                <input type="hidden" name="user_id" id="changePasswordUserId">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" id="changePasswordUsername" readonly style="background-color: #f9fafb;">
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" placeholder="Enter new password" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="Confirm new password" required>
                </div>
                <?php if (isset($password_error)): ?>
                    <div class="error" style="margin-bottom: 0;"><?php echo $password_error; ?></div>
                <?php endif; ?>
                <div style="display: flex; gap: 12px;">
                    <button type="button" class="btn btn-secondary" onclick="closeChangePasswordModal()" style="flex: 1;">Cancel</button>
                    <button type="submit" name="change_password" class="btn btn-success" style="flex: 1;">Change Password</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function openChangePasswordModal(userId, username) {
            document.getElementById('changePasswordUserId').value = userId;
            document.getElementById('changePasswordUsername').value = username;
            document.getElementById('changePasswordModal').style.display = 'flex';
        }
        
        function closeChangePasswordModal() {
            document.getElementById('changePasswordModal').style.display = 'none';
            // Reset form
            document.querySelector('.password-form').reset();
            <?php if (isset($password_error)): ?>
                window.location.href = 'users.php';
            <?php endif; ?>
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('changePasswordModal');
            if (event.target === modal) {
                closeChangePasswordModal();
            }
        }
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeChangePasswordModal();
            }
        });
    </script>
</body>
</html>