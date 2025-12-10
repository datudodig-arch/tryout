<?php
include 'config.php';
requireLogin();

$database = new Database();
$db = $database->getConnection();

$action = isset($_GET['action']) ? $_GET['action'] : 'create';
$id = isset($_GET['id']) ? $_GET['id'] : null;
$applicant = null;
$education = [];
$employment = [];

// Fetch applicant data for edit
if ($id && ($action == 'edit' || $action == 'view')) {
    $query = "SELECT * FROM applicants WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$id]);
    $applicant = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$applicant) {
        header("Location: index.php");
        exit();
    }
    
    // Decode JSON fields
    if (!empty($applicant['education_history'])) {
        $education = json_decode($applicant['education_history'], true);
        if ($education === null) $education = [];
    }
    if (!empty($applicant['employment_history'])) {
        $employment = json_decode($applicant['employment_history'], true);
        if ($employment === null) $employment = [];
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Prepare JSON data for education
    $education_data = [];
    if (isset($_POST['education_level'])) {
        for ($i = 0; $i < count($_POST['education_level']); $i++) {
            if (!empty($_POST['education_level'][$i])) {
                $education_data[] = [
                    'level' => $_POST['education_level'][$i],
                    'school' => $_POST['education_school'][$i],
                    'years_attended' => $_POST['education_years_attended'][$i],
                    'degree' => $_POST['education_degree'][$i],
                    'year' => $_POST['education_year'][$i]
                ];
            }
        }
    }
    
    // Prepare JSON data for employment
    $employment_data = [];
    if (isset($_POST['company'])) {
        for ($i = 0; $i < count($_POST['company']); $i++) {
            if (!empty($_POST['company'][$i])) {
                $employment_data[] = [
                    'company' => $_POST['company'][$i],
                    'position' => $_POST['position'][$i],
                    'duration' => $_POST['duration'][$i]
                ];
            }
        }
    }
    
    // Calculate age from date of birth
    $age = 0;
    if (!empty($_POST['dob'])) {
        $dob = new DateTime($_POST['dob']);
        $now = new DateTime();
        $age = $dob->diff($now)->y;
    }
    
    // Sanitize and prepare data
    $data = [
        'position_desired' => $_POST['position_desired'] ?? '',
        'application_date' => $_POST['application_date'] ?? '',
        'full_name' => $_POST['full_name'] ?? '',
        'nickname' => $_POST['nickname'] ?? '',
        'present_address' => $_POST['present_address'] ?? '',
        'permanent_address' => $_POST['permanent_address'] ?? '',
        'position_applied' => $_POST['position_applied'] ?? '',
        'sex' => $_POST['sex'] ?? '',
        'age' => $age,
        'civil_status' => $_POST['civil_status'] ?? '',
        'height' => $_POST['height'] ?? '',
        'weight' => $_POST['weight'] ?? '',
        'dob' => $_POST['dob'] ?? '',
        'pob' => $_POST['pob'] ?? '',
        'religion' => $_POST['religion'] ?? '',
        'nationality' => $_POST['nationality'] ?? '',
        'languages_spoken' => $_POST['languages_spoken'] ?? '',
        'address' => $_POST['address'] ?? '',
        'contact_no' => $_POST['contact_no'] ?? '',
        'email' => $_POST['email'] ?? '',
        'spouse' => $_POST['spouse'] ?? '',
        'spouse_occupation' => $_POST['spouse_occupation'] ?? '',
        'children_info' => $_POST['children_info'] ?? '',
        'father' => $_POST['father'] ?? '',
        'father_occupation' => $_POST['father_occupation'] ?? '',
        'mother' => $_POST['mother'] ?? '',
        'mother_occupation' => $_POST['mother_occupation'] ?? '',
        'emergency_contact_name' => $_POST['emergency_contact_name'] ?? '',
        'emergency_contact_address' => $_POST['emergency_contact_address'] ?? '',
        'emergency_contact_relationship' => $_POST['emergency_contact_relationship'] ?? '',
        'emergency_contact_number' => $_POST['emergency_contact_number'] ?? '',
        'education_history' => !empty($education_data) ? json_encode($education_data) : '[]',
        'employment_history' => !empty($employment_data) ? json_encode($employment_data) : '[]',
        'skills' => $_POST['skills'] ?? ''
    ];
    
    try {
        if ($action == 'create') {
            // Insert new applicant
            $query = "INSERT INTO applicants (" . implode(', ', array_keys($data)) . ") VALUES (:" . implode(', :', array_keys($data)) . ")";
            $stmt = $db->prepare($query);
            $stmt->execute($data);
            
            header("Location: index.php?message=added");
            exit();
            
        } else if ($action == 'edit' && $id) {
            // Update existing applicant
            $setClause = [];
            foreach (array_keys($data) as $field) {
                $setClause[] = "$field = :$field";
            }
            $query = "UPDATE applicants SET " . implode(', ', $setClause) . " WHERE id = :id";
            $stmt = $db->prepare($query);
            $data['id'] = $id;
            $stmt->execute($data);
            
            header("Location: index.php?message=updated");
            exit();
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo ucfirst($action); ?> Biodata - HR System</title>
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
            margin-bottom: 32px;
        }
        
        .page-title {
            color: #111827;
            font-size: 20px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }
        
        .form-container {
            background: white;
            border-radius: 8px;
            padding: 32px;
            border: 1px solid #e5e7eb;
        }
        
        .form-section {
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .section-title {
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
        
        .required::after {
            content: " *";
            color: #dc2626;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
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
        input[type="email"]:focus,
        input[type="date"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #9ca3af;
            box-shadow: 0 0 0 3px rgba(156, 163, 175, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        
        .form-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 16px;
        }
        
        .form-row-4 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 16px;
        }
        
        .add-btn {
            background-color: white;
            color: #374151;
            border: 1px solid #d1d5db;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            margin-top: 8px;
            transition: all 0.2s;
            font-size: 13px;
        }
        
        .add-btn:hover {
            background-color: #f9fafb;
            border-color: #9ca3af;
        }
        
        .remove-btn {
            background-color: white;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.2s;
        }
        
        .remove-btn:hover {
            background-color: #fef2f2;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #e5e7eb;
        }
        
        .save-btn {
            background-color: #374151;
            color: white;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid #374151;
        }
        
        .save-btn:hover {
            background-color: #4b5563;
        }
        
        .education-row,
        .employment-row {
            background: #f9fafb;
            padding: 16px;
            border-radius: 6px;
            margin-bottom: 12px;
            border: 1px solid #e5e7eb;
        }
        
        .form-note {
            color: #6b7280;
            font-size: 12px;
            margin-top: 4px;
        }
        
        .char-counter {
            text-align: right;
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }
        
        .error-message {
            background-color: #fef2f2;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .form-row,
            .form-row-3,
            .form-row-4 {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 16px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .form-actions .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
    <script>
        function addEducation() {
            const container = document.getElementById('education-container');
            const div = document.createElement('div');
            div.className = 'education-row';
            div.innerHTML = `
                <div class="form-row-4">
                    <div class="form-group">
                        <label>Education Level</label>
                        <input type="text" name="education_level[]" placeholder="e.g., Elementary, High School, College">
                    </div>
                    <div class="form-group">
                        <label>School Name</label>
                        <input type="text" name="education_school[]" placeholder="Name of school/university">
                    </div>
                    <div class="form-group">
                        <label>Years Attended</label>
                        <input type="text" name="education_years_attended[]" placeholder="e.g., 2010-2014">
                    </div>
                    <div class="form-group">
                        <label>Degree/Course</label>
                        <input type="text" name="education_degree[]" placeholder="Degree or course taken">
                    </div>
                    <div class="form-group">
                        <label>Year Graduated</label>
                        <input type="text" name="education_year[]" placeholder="Year graduated">
                    </div>
                    <div class="form-group" style="align-self: end;">
                        <button type="button" class="remove-btn" onclick="this.parentElement.parentElement.parentElement.remove()">Remove</button>
                    </div>
                </div>
            `;
            container.appendChild(div);
        }
        
        function addEmployment() {
            const container = document.getElementById('employment-container');
            const div = document.createElement('div');
            div.className = 'employment-row';
            div.innerHTML = `
                <div class="form-row">
                    <div class="form-group">
                        <label>Company Name</label>
                        <input type="text" name="company[]" placeholder="Name of company">
                    </div>
                    <div class="form-group">
                        <label>Position</label>
                        <input type="text" name="position[]" placeholder="Job position">
                    </div>
                    <div class="form-group">
                        <label>Duration</label>
                        <input type="text" name="duration[]" placeholder="e.g., 2020-2023">
                    </div>
                    <div class="form-group" style="align-self: end;">
                        <button type="button" class="remove-btn" onclick="this.parentElement.parentElement.parentElement.remove()">Remove</button>
                    </div>
                </div>
            `;
            container.appendChild(div);
        }
        
        // Calculate age from date of birth
        function calculateAge() {
            const dobInput = document.querySelector('input[name="dob"]');
            if (dobInput && dobInput.value) {
                const dob = new Date(dobInput.value);
                const today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                const monthDiff = today.getMonth() - dob.getMonth();
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                document.querySelector('input[name="age"]').value = age;
            }
        }
        
        // Character counter for textareas
        function setupCharCounter(textareaId, maxChars) {
            const textarea = document.getElementById(textareaId);
            if (textarea) {
                const counter = document.createElement('div');
                counter.className = 'char-counter';
                counter.textContent = `0/${maxChars} characters`;
                textarea.parentElement.appendChild(counter);
                
                textarea.addEventListener('input', function() {
                    const currentLength = this.value.length;
                    counter.textContent = `${currentLength}/${maxChars} characters`;
                    
                    if (currentLength > maxChars) {
                        counter.style.color = '#dc2626';
                    } else {
                        counter.style.color = '#9ca3af';
                    }
                });
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            setupCharCounter('skills', 1000);
            
            // Set up age calculation
            const dobInput = document.querySelector('input[name="dob"]');
            if (dobInput) {
                dobInput.addEventListener('change', calculateAge);
            }
            
            // Show error message if exists
            <?php if (isset($error)): ?>
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.textContent = '<?php echo addslashes($error); ?>';
                document.querySelector('.form-container').insertBefore(errorDiv, document.querySelector('.form-container').firstChild);
            <?php endif; ?>
        });
    </script>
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
            <h1 class="page-title">
                <?php echo $action == 'create' ? 'Add New Applicant' : 'Edit Applicant'; ?>
            </h1>
        </div>
        
        <div class="form-container">
            <form method="POST">
                <!-- Position Desired & Application Date -->
                <div class="form-section">
                    <h2 class="section-title">Application Information</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">Position Desired</label>
                            <input type="text" name="position_desired" value="<?php echo htmlspecialchars($applicant['position_desired'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Application Date</label>
                            <input type="date" name="application_date" value="<?php echo htmlspecialchars($applicant['application_date'] ?? date('Y-m-d')); ?>">
                        </div>
                    </div>
                </div>

                <!-- Personal Information -->
                <div class="form-section">
                    <h2 class="section-title">Personal Information</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">Full Name</label>
                            <input type="text" name="full_name" value="<?php echo htmlspecialchars($applicant['full_name'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nickname</label>
                            <input type="text" name="nickname" value="<?php echo htmlspecialchars($applicant['nickname'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Present Address</label>
                        <textarea name="present_address" rows="2"><?php echo htmlspecialchars($applicant['present_address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Permanent Address</label>
                        <textarea name="permanent_address" rows="2"><?php echo htmlspecialchars($applicant['permanent_address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Position Applied</label>
                            <input type="text" name="position_applied" value="<?php echo htmlspecialchars($applicant['position_applied'] ?? ''); ?>" placeholder="e.g., Software Developer">
                        </div>
                        <div class="form-group">
                            <label>Sex</label>
                            <select name="sex">
                                <option value="">Select Sex</option>
                                <option value="Male" <?php echo ($applicant['sex'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($applicant['sex'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Age</label>
                            <input type="number" name="age" value="<?php echo htmlspecialchars($applicant['age'] ?? ''); ?>" min="18" max="100">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Civil Status</label>
                            <input type="text" name="civil_status" value="<?php echo htmlspecialchars($applicant['civil_status'] ?? ''); ?>" placeholder="e.g., Single, Married">
                        </div>
                        <div class="form-group">
                            <label>Date of Birth</label>
                            <input type="date" name="dob" value="<?php echo htmlspecialchars($applicant['dob'] ?? ''); ?>" onchange="calculateAge()">
                        </div>
                        <div class="form-group">
                            <label>Place of Birth</label>
                            <input type="text" name="pob" value="<?php echo htmlspecialchars($applicant['pob'] ?? ''); ?>" placeholder="City, Province">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Religion</label>
                            <input type="text" name="religion" value="<?php echo htmlspecialchars($applicant['religion'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Nationality</label>
                            <input type="text" name="nationality" value="<?php echo htmlspecialchars($applicant['nationality'] ?? 'Filipino'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Language Spoken</label>
                            <input type="text" name="languages_spoken" value="<?php echo htmlspecialchars($applicant['languages_spoken'] ?? ''); ?>" placeholder="e.g., English, Filipino">
                        </div>
                    </div>
                    
                    <div class="form-row-3">
                        <div class="form-group">
                            <label>Height</label>
                            <input type="text" name="height" value="<?php echo htmlspecialchars($applicant['height'] ?? ''); ?>" placeholder="e.g., 5'6&quot;">
                        </div>
                        <div class="form-group">
                            <label>Weight</label>
                            <input type="text" name="weight" value="<?php echo htmlspecialchars($applicant['weight'] ?? ''); ?>" placeholder="e.g., 60kg">
                        </div>
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="text" name="contact_no" value="<?php echo htmlspecialchars($applicant['contact_no'] ?? ''); ?>" placeholder="e.g., 0917-XXX-XXXX">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($applicant['email'] ?? ''); ?>" placeholder="email@example.com">
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="address" value="<?php echo htmlspecialchars($applicant['address'] ?? ''); ?>" placeholder="Current address">
                        </div>
                    </div>
                </div>

                <!-- Family Information -->
                <div class="form-section">
                    <h2 class="section-title">Family Information</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Name of Spouse</label>
                            <input type="text" name="spouse" value="<?php echo htmlspecialchars($applicant['spouse'] ?? ''); ?>" placeholder="Full name of spouse">
                        </div>
                        <div class="form-group">
                            <label>Spouse Occupation</label>
                            <input type="text" name="spouse_occupation" value="<?php echo htmlspecialchars($applicant['spouse_occupation'] ?? ''); ?>" placeholder="Occupation of spouse">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Children's Names and Dates of Birth</label>
                        <textarea name="children_info" rows="3" placeholder="Enter each child's name and date of birth on a new line"><?php echo htmlspecialchars($applicant['children_info'] ?? ''); ?></textarea>
                        <div class="form-note">Enter each child on a new line (e.g., Juan Dela Cruz - January 1, 2010)</div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Father's Name</label>
                            <input type="text" name="father" value="<?php echo htmlspecialchars($applicant['father'] ?? ''); ?>" placeholder="Full name of father">
                        </div>
                        <div class="form-group">
                            <label>Father's Occupation</label>
                            <input type="text" name="father_occupation" value="<?php echo htmlspecialchars($applicant['father_occupation'] ?? ''); ?>" placeholder="Occupation of father">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Mother's Name</label>
                            <input type="text" name="mother" value="<?php echo htmlspecialchars($applicant['mother'] ?? ''); ?>" placeholder="Full name of mother">
                        </div>
                        <div class="form-group">
                            <label>Mother's Occupation</label>
                            <input type="text" name="mother_occupation" value="<?php echo htmlspecialchars($applicant['mother_occupation'] ?? ''); ?>" placeholder="Occupation of mother">
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="form-section">
                    <h2 class="section-title">Emergency Contact</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Person to be Contacted in Case of Emergency</label>
                            <input type="text" name="emergency_contact_name" value="<?php echo htmlspecialchars($applicant['emergency_contact_name'] ?? ''); ?>" placeholder="Full name">
                        </div>
                        <div class="form-group">
                            <label>Relationship</label>
                            <input type="text" name="emergency_contact_relationship" value="<?php echo htmlspecialchars($applicant['emergency_contact_relationship'] ?? ''); ?>" placeholder="e.g., Spouse, Parent, Sibling">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Emergency Contact Address</label>
                        <textarea name="emergency_contact_address" rows="2"><?php echo htmlspecialchars($applicant['emergency_contact_address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Emergency Contact Number</label>
                        <input type="text" name="emergency_contact_number" value="<?php echo htmlspecialchars($applicant['emergency_contact_number'] ?? ''); ?>" placeholder="Contact number">
                    </div>
                </div>

                <!-- Education History -->
                <div class="form-section">
                    <h2 class="section-title">Educational Background</h2>
                    <div id="education-container">
                        <?php if (!empty($education)): ?>
                            <?php foreach ($education as $edu): ?>
                            <div class="education-row">
                                <div class="form-row-4">
                                    <div class="form-group">
                                        <label>Education Level</label>
                                        <input type="text" name="education_level[]" value="<?php echo htmlspecialchars($edu['level'] ?? ''); ?>" placeholder="e.g., Elementary, High School, College">
                                    </div>
                                    <div class="form-group">
                                        <label>School Name</label>
                                        <input type="text" name="education_school[]" value="<?php echo htmlspecialchars($edu['school'] ?? ''); ?>" placeholder="Name of school/university">
                                    </div>
                                    <div class="form-group">
                                        <label>Years Attended</label>
                                        <input type="text" name="education_years_attended[]" value="<?php echo htmlspecialchars($edu['years_attended'] ?? ''); ?>" placeholder="e.g., 2010-2014">
                                    </div>
                                    <div class="form-group">
                                        <label>Degree/Course</label>
                                        <input type="text" name="education_degree[]" value="<?php echo htmlspecialchars($edu['degree'] ?? ''); ?>" placeholder="Degree or course taken">
                                    </div>
                                    <div class="form-group">
                                        <label>Year Graduated</label>
                                        <input type="text" name="education_year[]" value="<?php echo htmlspecialchars($edu['year'] ?? ''); ?>" placeholder="Year graduated">
                                    </div>
                                    <div class="form-group" style="align-self: end;">
                                        <button type="button" class="remove-btn" onclick="this.parentElement.parentElement.parentElement.remove()">Remove</button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="education-row">
                                <div class="form-row-4">
                                    <div class="form-group">
                                        <label>Education Level</label>
                                        <input type="text" name="education_level[]" placeholder="e.g., Elementary, High School, College">
                                    </div>
                                    <div class="form-group">
                                        <label>School Name</label>
                                        <input type="text" name="education_school[]" placeholder="Name of school/university">
                                    </div>
                                    <div class="form-group">
                                        <label>Years Attended</label>
                                        <input type="text" name="education_years_attended[]" placeholder="e.g., 2010-2014">
                                    </div>
                                    <div class="form-group">
                                        <label>Degree/Course</label>
                                        <input type="text" name="education_degree[]" placeholder="Degree or course taken">
                                    </div>
                                    <div class="form-group">
                                        <label>Year Graduated</label>
                                        <input type="text" name="education_year[]" placeholder="Year graduated">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="add-btn" onclick="addEducation()">+ Add Education</button>
                </div>

                <!-- Employment History -->
                <div class="form-section">
                    <h2 class="section-title">Employment History</h2>
                    <div id="employment-container">
                        <?php if (!empty($employment)): ?>
                            <?php foreach ($employment as $emp): ?>
                            <div class="employment-row">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Company Name</label>
                                        <input type="text" name="company[]" value="<?php echo htmlspecialchars($emp['company'] ?? ''); ?>" placeholder="Name of company">
                                    </div>
                                    <div class="form-group">
                                        <label>Position</label>
                                        <input type="text" name="position[]" value="<?php echo htmlspecialchars($emp['position'] ?? ''); ?>" placeholder="Job position">
                                    </div>
                                    <div class="form-group">
                                        <label>Duration</label>
                                        <input type="text" name="duration[]" value="<?php echo htmlspecialchars($emp['duration'] ?? ''); ?>" placeholder="e.g., 2020-2023">
                                    </div>
                                    <div class="form-group" style="align-self: end;">
                                        <button type="button" class="remove-btn" onclick="this.parentElement.parentElement.parentElement.remove()">Remove</button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="employment-row">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Company Name</label>
                                        <input type="text" name="company[]" placeholder="Name of company">
                                    </div>
                                    <div class="form-group">
                                        <label>Position</label>
                                        <input type="text" name="position[]" placeholder="Job position">
                                    </div>
                                    <div class="form-group">
                                        <label>Duration</label>
                                        <input type="text" name="duration[]" placeholder="e.g., 2020-2023">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="add-btn" onclick="addEmployment()">+ Add Employment</button>
                </div>

                <!-- Skills -->
                <div class="form-section">
                    <h2 class="section-title">Skills & Qualifications</h2>
                    <div class="form-group">
                        <label>Skills (separate with commas)</label>
                        <textarea name="skills" id="skills" rows="4" placeholder="e.g., PHP, MySQL, HTML, CSS, JavaScript, Communication Skills"><?php echo htmlspecialchars($applicant['skills'] ?? ''); ?></textarea>
                        <div class="form-note">List all relevant skills, separated by commas</div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn save-btn">
                        <?php echo $action == 'create' ? 'Save Applicant' : 'Update Applicant'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>