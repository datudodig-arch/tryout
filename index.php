<?php
include 'config.php';
requireLogin();

$database = new Database();
$db = $database->getConnection();

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isAdmin() && isset($_GET['id'])) {
    $stmt = $db->prepare("DELETE FROM applicants WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: index.php?message=deleted");
    exit();
}

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';
$params = [];

if (!empty($search)) {
    $where = "WHERE full_name LIKE ? OR email LIKE ?";
    $search_term = "%$search%";
    $params = [$search_term, $search_term];
}

// Fetch applicants
$query = "SELECT * FROM applicants $where ORDER BY date_created DESC";
$stmt = $db->prepare($query);

if (!empty($params)) {
    $stmt->execute($params);
} else {
    $stmt->execute();
}

$applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get counts
$total_query = "SELECT COUNT(*) as total FROM applicants";
$total_stmt = $db->prepare($total_query);
$total_stmt->execute();
$total_result = $total_stmt->fetch(PDO::FETCH_ASSOC);
$total_applicants = $total_result['total'] ?? 0;

$today = date('Y-m-d');
$today_query = "SELECT COUNT(*) as today_count FROM applicants WHERE DATE(date_created) = ?";
$today_stmt = $db->prepare($today_query);
$today_stmt->execute([$today]);
$today_result = $today_stmt->fetch(PDO::FETCH_ASSOC);
$today_applicants = $today_result['today_count'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - HR System</title>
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
        
        .btn-success {
            background-color: #374151;
            color: white;
            border: 1px solid #374151;
        }
        
        .btn-success:hover {
            background-color: #4b5563;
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
        }
        
        .dashboard-title {
            color: #111827;
            margin-bottom: 24px;
            font-size: 24px;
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
        
        .search-box {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
        }
        
        .search-box input {
            flex: 1;
            max-width: 400px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            background-color: white;
            color: #374151;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
        }
        
        .table-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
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
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        
        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
            font-feature-settings: "tnum";
        }
        
        .stat-label {
            color: #6b7280;
            font-size: 13px;
            font-weight: 500;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #9ca3af;
            box-shadow: 0 0 0 3px rgba(156, 163, 175, 0.1);
        }
        
        button[type="submit"] {
            background-color: #374151;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        
        button[type="submit"]:hover {
            background-color: #4b5563;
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
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php if (isset($_GET['message'])): ?>
            <div class="message">
                <?php 
                if ($_GET['message'] == 'deleted') echo "✓ Applicant deleted successfully";
                if ($_GET['message'] == 'added') echo "✓ Applicant added successfully";
                if ($_GET['message'] == 'updated') echo "✓ Applicant updated successfully";
                ?>
            </div>
        <?php endif; ?>
        
        <h1 class="dashboard-title">Applicant Dashboard</h1>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_applicants; ?></div>
                <div class="stat-label">Total Applicants</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $today_applicants; ?></div>
                <div class="stat-label">Today's Applicants</div>
            </div>
        </div>
        
        <div class="search-box">
            <form method="GET" style="display: flex; gap: 8px; width: 100%; align-items: center;">
                <input type="text" name="search" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="index.php" class="btn btn-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="action-buttons">
            <a href="biodata.php?action=create" class="btn btn-success">+ Add New Applicant</a>
            <?php if (isAdmin()): ?>
                <a href="users.php" class="btn btn-secondary">Manage Users</a>
            <?php endif; ?>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Position</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Date Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($applicants)): ?>
                        <?php foreach ($applicants as $applicant): ?>
                        <tr>
                            <td style="font-family: 'Monaco', 'Menlo', monospace; color: #6b7280;"><?php echo $applicant['id']; ?></td>
                            <td><?php echo htmlspecialchars($applicant['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($applicant['position_applied']); ?></td>
                            <td><?php echo htmlspecialchars($applicant['email']); ?></td>
                            <td><?php echo htmlspecialchars($applicant['contact_no']); ?></td>
                            <td style="color: #6b7280; font-size: 13px;"><?php echo date('M d, Y', strtotime($applicant['date_created'])); ?></td>
                            <td>
                                <div class="action-buttons-cell">
                                    <a href="view_applicant.php?id=<?php echo $applicant['id']; ?>" class="btn btn-primary">View</a>
                                    <a href="biodata.php?action=edit&id=<?php echo $applicant['id']; ?>" class="btn btn-secondary">Edit</a>
                                    <?php if (isAdmin()): ?>
                                        <a href="index.php?action=delete&id=<?php echo $applicant['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this applicant?')">Delete</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty-state">
                            <?php if (!empty($search)): ?>
                                No applicants found for "<?php echo htmlspecialchars($search); ?>"
                                <a href="index.php" style="color: #374151; margin-left: 8px; text-decoration: none; font-weight: 500;">Show all</a>
                            <?php else: ?>
                                No applicants found. <a href="biodata.php?action=create" style="color: #374151; text-decoration: none; font-weight: 500;">Add first applicant</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>