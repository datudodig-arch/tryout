<?php
include 'config.php';
requireLogin();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM applicants WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$_GET['id']]);
$applicant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$applicant) {
    header("Location: index.php");
    exit();
}

// Decode JSON fields
$education = $applicant['education_history'] ? json_decode($applicant['education_history'], true) : [];
$employment = $applicant['employment_history'] ? json_decode($applicant['employment_history'], true) : [];
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($applicant['full_name']); ?> - HR System</title>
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
            line-height: 1.5;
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
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 32px;
        }
        
        .page-title {
            color: #111827;
            font-size: 20px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }
        
        .applicant-header {
            background: white;
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid #e5e7eb;
        }
        
        .applicant-name {
            color: #111827;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
        }
        
        .applicant-position {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 16px;
        }
        
        .basic-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }
        
        .info-item {
            background: #f9fafb;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }
        
        .info-label {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            font-weight: 500;
        }
        
        .info-value {
            font-size: 14px;
            font-weight: 500;
            color: #374151;
        }
        
        .info-section {
            background: white;
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 16px;
            border: 1px solid #e5e7eb;
        }
        
        .section-title {
            color: #111827;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .info-row {
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .row-label {
            font-weight: 500;
            color: #6b7280;
            margin-bottom: 4px;
            font-size: 13px;
        }
        
        .row-value {
            color: #374151;
            font-size: 14px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        
        table th {
            background-color: #f9fafb;
            color: #374151;
            font-weight: 600;
            text-align: left;
            padding: 12px 16px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
        }
        
        table tr:hover {
            background-color: #f9fafb;
        }
        
        .skills-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }
        
        .skill-tag {
            background: #f3f4f6;
            color: #374151;
            padding: 4px 12px;
            border-radius: 16px;
            font-size: 13px;
            font-weight: 400;
            border: 1px solid #e5e7eb;
        }
        
        .print-btn {
            background-color: white;
            color: #374151;
            border: 1px solid #d1d5db;
        }
        
        .print-btn:hover {
            background-color: #f9fafb;
            border-color: #9ca3af;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            margin-top: 24px;
        }
        
        .empty-state {
            text-align: center;
            padding: 32px;
            color: #9ca3af;
            font-size: 14px;
            font-style: normal;
        }
        
        .metadata {
            color: #6b7280;
            font-size: 12px;
            margin-top: 4px;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 16px;
            }
            
            .applicant-header,
            .info-section {
                padding: 20px;
            }
            
            .basic-info {
                grid-template-columns: 1fr;
            }
            
            .page-header {
                flex-direction: column;
                gap: 16px;
            }
            
            .action-buttons {
                align-self: flex-start;
            }
        }
        
        @media print {
            .header,
            .page-header,
            .btn {
                display: none;
            }
            
            body {
                background: white;
            }
            
            .container {
                padding: 0;
                max-width: none;
            }
            
            .info-section {
                border: 1px solid #d1d5db;
                page-break-inside: avoid;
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
        </div>
    </div>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">Applicant Profile</h1>
                <div class="metadata">ID: <?php echo htmlspecialchars($applicant['id']); ?></div>
            </div>
            <div class="action-buttons">
                <a href="biodata.php?action=edit&id=<?php echo $applicant['id']; ?>" class="btn btn-primary">Edit Profile</a>
                <button onclick="window.print()" class="btn print-btn">Print</button>
            </div>
        </div>
        
        <div class="applicant-header">
            <div class="applicant-name"><?php echo htmlspecialchars($applicant['full_name']); ?></div>
            <?php if ($applicant['position_applied']): ?>
                <div class="applicant-position">Applied for: <?php echo htmlspecialchars($applicant['position_applied']); ?></div>
            <?php endif; ?>
            
            <div class="basic-info">
                <?php if ($applicant['email']): ?>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($applicant['email']); ?></div>
                </div>
                <?php endif; ?>
                
                <?php if ($applicant['contact_no']): ?>
                <div class="info-item">
                    <div class="info-label">Contact</div>
                    <div class="info-value"><?php echo htmlspecialchars($applicant['contact_no']); ?></div>
                </div>
                <?php endif; ?>
                
                <?php if ($applicant['dob']): ?>
                <div class="info-item">
                    <div class="info-label">Date of Birth</div>
                    <div class="info-value"><?php echo date('F d, Y', strtotime($applicant['dob'])); ?></div>
                </div>
                <?php endif; ?>
                
                <?php if ($applicant['sex']): ?>
                <div class="info-item">
                    <div class="info-label">Sex</div>
                    <div class="info-value"><?php echo htmlspecialchars($applicant['sex']); ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Personal Information -->
        <div class="info-section">
            <h2 class="section-title">Personal Information</h2>
            
            <?php if ($applicant['civil_status']): ?>
            <div class="info-row">
                <div class="row-label">Civil Status</div>
                <div class="row-value"><?php echo htmlspecialchars($applicant['civil_status']); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($applicant['pob']): ?>
            <div class="info-row">
                <div class="row-label">Place of Birth</div>
                <div class="row-value"><?php echo htmlspecialchars($applicant['pob']); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($applicant['religion']): ?>
            <div class="info-row">
                <div class="row-label">Religion</div>
                <div class="row-value"><?php echo htmlspecialchars($applicant['religion']); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($applicant['nationality']): ?>
            <div class="info-row">
                <div class="row-label">Nationality</div>
                <div class="row-value"><?php echo htmlspecialchars($applicant['nationality']); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($applicant['height']): ?>
            <div class="info-row">
                <div class="row-label">Height</div>
                <div class="row-value"><?php echo htmlspecialchars($applicant['height']); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($applicant['weight']): ?>
            <div class="info-row">
                <div class="row-label">Weight</div>
                <div class="row-value"><?php echo htmlspecialchars($applicant['weight']); ?></div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Contact Information -->
        <div class="info-section">
            <h2 class="section-title">Contact Information</h2>
            
            <?php if ($applicant['address']): ?>
            <div class="info-row">
                <div class="row-label">Address</div>
                <div class="row-value"><?php echo nl2br(htmlspecialchars($applicant['address'])); ?></div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Family Information -->
        <div class="info-section">
            <h2 class="section-title">Family Information</h2>
            
            <?php if ($applicant['father']): ?>
            <div class="info-row">
                <div class="row-label">Father's Name</div>
                <div class="row-value"><?php echo htmlspecialchars($applicant['father']); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($applicant['mother']): ?>
            <div class="info-row">
                <div class="row-label">Mother's Name</div>
                <div class="row-value"><?php echo htmlspecialchars($applicant['mother']); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($applicant['spouse']): ?>
            <div class="info-row">
                <div class="row-label">Spouse</div>
                <div class="row-value"><?php echo htmlspecialchars($applicant['spouse']); ?></div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Education History -->
        <?php if (!empty($education)): ?>
        <div class="info-section">
            <h2 class="section-title">Education History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Level</th>
                        <th>School</th>
                        <th>Degree/Course</th>
                        <th>Year</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($education as $edu): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($edu['level'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($edu['school'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($edu['degree'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($edu['year'] ?? ''); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Employment History -->
        <?php if (!empty($employment)): ?>
        <div class="info-section">
            <h2 class="section-title">Employment History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Position</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employment as $emp): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($emp['company'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($emp['position'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($emp['duration'] ?? ''); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Skills -->
        <?php if ($applicant['skills']): ?>
        <div class="info-section">
            <h2 class="section-title">Skills & Qualifications</h2>
            <div class="skills-list">
                <?php 
                $skills = explode(',', $applicant['skills']);
                foreach ($skills as $skill):
                    $skill = trim($skill);
                    if (!empty($skill)):
                ?>
                <span class="skill-tag"><?php echo htmlspecialchars($skill); ?></span>
                <?php 
                    endif;
                endforeach; 
                ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Record Information -->
        <div class="info-section">
            <h2 class="section-title">Record Information</h2>
            <div class="info-row">
                <div class="row-label">Date Created</div>
                <div class="row-value"><?php echo date('F d, Y h:i A', strtotime($applicant['date_created'])); ?></div>
            </div>
        </div>
    </div>
</body>
</html>