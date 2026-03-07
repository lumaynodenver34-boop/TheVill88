<?php

session_start();

$uploadDir = 'uploads/';
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
$maxFileSize = 5 * 1024 * 1024;

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$fullname  = isset($_POST['fullname']) ? trim($_POST['fullname']) : 'Not provided';
$age       = isset($_POST['age']) ? (int)$_POST['age'] : '?';
$course    = isset($_POST['course']) ? trim($_POST['course']) : 'Not provided';
$email     = isset($_POST['email']) ? trim($_POST['email']) : 'Not provided';
$gender    = isset($_POST['gender']) ? $_POST['gender'] : 'Not specified';
$bio       = isset($_POST['bio']) ? trim($_POST['bio']) : '';

$hobbies = isset($_POST['hobbies']) && is_array($_POST['hobbies']) ? $_POST['hobbies'] : [];

$imagePath = null;
$uploadError = null;
$imageSavedName = null;

if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['profile_image'];
    $fileTmpPath = $file['tmp_name'];
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileType = mime_content_type($fileTmpPath);

    if (!in_array($fileType, $allowedTypes)) {
        $uploadError = 'Only JPG, PNG, or GIF images are allowed.';
    }
    elseif ($fileSize > $maxFileSize) {
        $uploadError = 'File size must be less than 5MB.';
    } else {
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = uniqid('prof_', true) . '.' . $fileExtension;
        $destination = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destination)) {
            $imageSavedName = $newFileName;
            $imagePath = $destination;
        } else {
            $uploadError = 'Failed to move uploaded file. Check folder permissions.';
        }
    }
} elseif ($_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
    $uploadError = 'File upload error. Code: ' . $_FILES['profile_image']['error'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile | Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(145deg, #f0f4ff 0%, #dbe4f3 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            padding: 2rem 1rem;
        }
        .profile-card {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(12px);
            border-radius: 2.5rem;
            box-shadow: 0 30px 50px rgba(0,20,40,0.2);
            border: 1px solid rgba(255,255,255,0.6);
            overflow: hidden;
            padding: 2rem 2rem 2.5rem;
        }
        .avatar-frame {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 15px 25px rgba(0,0,0,0.1);
            background: #eef2f7;
        }
        .profile-name {
            font-size: 2.6rem;
            font-weight: 700;
            color: #0f1f3a;
            letter-spacing: -0.02em;
            margin-bottom: 0.2rem;
        }
        .badge-hobby {
            background: #e6ecf5;
            color: #1d344f;
            font-weight: 500;
            padding: 0.5rem 1.2rem;
            border-radius: 60px;
            font-size: 0.95rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
            transition: 0.1s;
            border: 1px solid rgba(255,255,255,0.7);
        }
        .info-grid {
            background: #f8fbfe;
            border-radius: 2rem;
            padding: 1.8rem;
            margin: 1.5rem 0;
        }
        .info-label {
            font-weight: 600;
            color: #3f5579;
            width: 120px;
        }
        .bio-text {
            background: white;
            border-radius: 1.5rem;
            padding: 1.5rem;
            border-left: 6px solid #3a7bd5;
            font-size: 1.1rem;
            line-height: 1.6;
            color: #1b2c47;
        }
        .back-home {
            border-radius: 60px;
            background: #1a2b4c;
            color: white;
            border: none;
            padding: 0.8rem 2.2rem;
            font-weight: 500;
            text-decoration: none;
            transition: 0.2s;
            display: inline-block;
        }
        .back-home:hover {
            background: #2d4068;
            color: white;
            transform: translateY(-3px);
        }
        .error-msg {
            background: #ffeaee;
            border-radius: 60px;
            padding: 0.5rem 1.5rem;
            color: #b02a37;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-9">
                <div class="profile-card">

                    <div class="d-flex flex-column flex-sm-row align-items-center gap-4 gap-sm-5">
                        <?php if ($imagePath && file_exists($imagePath)): ?>
                            <img src="<?php echo $imagePath; ?>" alt="Profile image" class="avatar-frame">
                        <?php else: ?>
                            <div class="avatar-frame d-flex align-items-center justify-content-center bg-secondary-subtle text-secondary">
                                <span style="font-size: 3rem;">📸</span>
                            </div>
                        <?php endif; ?>

                        <div class="text-center text-sm-start">
                            <div class="profile-name"><?php echo htmlspecialchars($fullname); ?></div>
                            <div class="d-flex flex-wrap gap-3 mt-2 justify-content-center justify-content-sm-start">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill">🎓 <?php echo htmlspecialchars($course); ?></span>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary px-4 py-2 rounded-pill">⚡ Age <?php echo $age; ?></span>
                                <span class="badge bg-info bg-opacity-10 text-info-emphasis px-4 py-2 rounded-pill"><?php echo htmlspecialchars($gender); ?></span>
                            </div>
                        </div>
                    </div>

                    <?php if ($uploadError): ?>
                        <div class="alert alert-danger mt-4 rounded-5">⚠️ <?php echo $uploadError; ?></div>
                    <?php elseif (!$imagePath && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE): ?>
                        <div class="alert alert-warning mt-4 rounded-5">🖼️ Profile image could not be processed (optional display).</div>
                    <?php endif; ?>

                    <div class="info-grid mt-4">
                        <div class="row g-4">
                            <div class="col-12 col-md-6">
                                <div class="d-flex align-items-center">
                                    <span class="info-label">📧 Email</span>
                                    <span class="ms-2"><a href="mailto:<?php echo htmlspecialchars($email); ?>"><?php echo htmlspecialchars($email); ?></a></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="d-flex align-items-center">
                                    <span class="info-label">⚥ Gender</span>
                                    <span class="ms-2"><?php echo htmlspecialchars($gender); ?></span>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($hobbies)): ?>
                        <hr class="my-4">
                        <div>
                            <span class="info-label d-inline-block mb-3">🧩 Hobbies</span>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($hobbies as $hobby): ?>
                                    <span class="badge-hobby">#<?php echo htmlspecialchars($hobby); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php if (count($hobbies) < 5): ?>
                                <p class="text-warning-emphasis small mt-2">(you selected <?php echo count($hobbies); ?> – but at least 5 were recommended)</p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3">
                        <h5 class="fw-semibold mb-3">📝 short biography</h5>
                        <div class="bio-text">
                            <?php echo nl2br(htmlspecialchars($bio ?: 'No biography provided.')); ?>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <a href="index.php" class="back-home">← create another profile</a>
                    </div>

                    <p class="text-muted small text-center mt-4 mb-0">✨ profile generated on the fly</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>