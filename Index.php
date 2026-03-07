<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Profile Generator | Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(145deg, #f0f4ff 0%, #e6edf9 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }
        .form-card {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 2rem;
            box-shadow: 0 20px 40px rgba(0,20,50,0.15);
            padding: 2rem 2rem 2.5rem;
        }
        .form-title {
            color: #1a2b4c;
            font-weight: 600;
            letter-spacing: -0.02em;
            border-left: 6px solid #3a7bd5;
            padding-left: 1.2rem;
            margin-bottom: 2rem;
        }
        .btn-submit {
            background: #1a2b4c;
            border: none;
            border-radius: 60px;
            padding: 0.8rem 2.5rem;
            font-weight: 500;
            letter-spacing: 0.3px;
            transition: 0.2s;
        }
        .btn-submit:hover {
            background: #2c3f66;
            transform: scale(1.02);
            box-shadow: 0 8px 18px rgba(26,43,76,0.25);
        }
        .form-label {
            font-weight: 500;
            color: #1e3349;
            margin-bottom: 0.25rem;
        }
        .required::after {
            content: " *";
            color: #dc3545;
            font-weight: 600;
        }
        .gender-group, .hobby-group {
            background: #f8fafd;
            padding: 0.8rem 1rem;
            border-radius: 1rem;
        }
        .file-upload-box {
            border: 2px dashed #b3c6e0;
            border-radius: 1.5rem;
            padding: 1.2rem 1.5rem;
            background: #fcfdff;
            text-align: center;
            cursor: pointer;
            transition: 0.15s;
        }
        .file-upload-box:hover {
            border-color: #3a7bd5;
            background: #f5f9ff;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-9">
                <div class="form-card">
                    <h2 class="form-title h1">📋 create your profile</h2>
                    <form action="profile.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label for="fullname" class="form-label required">Full Name</label>
                            <input type="text" class="form-control form-control-lg rounded-4" id="fullname" name="fullname" placeholder="e.g., Alex Rivera" required>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-5">
                                <label for="age" class="form-label required">Age</label>
                                <input type="number" class="form-control form-control-lg rounded-4" id="age" name="age" placeholder="24" min="1" max="120" required>
                            </div>
                            <div class="col-md-7">
                                <label for="course" class="form-label required">Course / Program</label>
                                <input type="text" class="form-control form-control-lg rounded-4" id="course" name="course" placeholder="e.g., BSc Computer Science" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label required">Email address</label>
                            <input type="email" class="form-control form-control-lg rounded-4" id="email" name="email" placeholder="hello@domain.com" required>
                        </div>

                        <div class="mb-4">
                            <span class="form-label required d-block">Gender</span>
                            <div class="gender-group d-flex flex-wrap gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="genderMale" value="Male" required>
                                    <label class="form-check-label" for="genderMale">Male</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="Female">
                                    <label class="form-check-label" for="genderFemale">Female</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="genderOther" value="Other">
                                    <label class="form-check-label" for="genderOther">Other / Prefer not to say</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <span class="form-label required d-block">Hobbies (select at least five)</span>
                            <div class="hobby-group row row-cols-2 row-cols-sm-3 g-2">
                                <?php
                                $hobbyList = ['Reading', 'Traveling', 'Photography', 'Gaming', 'Cooking', 'Hiking', 'Music', 'Sports', 'Writing', 'Yoga', 'Dancing', 'Art'];
                                foreach ($hobbyList as $hobby) {
                                    $id = 'hobby_' . strtolower($hobby);
                                    echo '<div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" name="hobbies[]" value="' . $hobby . '" id="' . $id . '"><label class="form-check-label" for="' . $id . '">' . $hobby . '</label></div></div>';
                                }
                                ?>
                            </div>
                            <div class="form-text text-muted mt-2">✔ pick at least five – show us your passions</div>
                        </div>

                        <div class="mb-4">
                            <label for="bio" class="form-label required">Short biography</label>
                            <textarea class="form-control rounded-4" id="bio" name="bio" rows="3" placeholder="Tell us a bit about yourself, your aspirations, or fun facts..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="profileImage" class="form-label required">Profile image</label>
                            <div class="file-upload-box" onclick="document.getElementById('profileImage').click();">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#3a7bd5" class="bi bi-cloud-upload" viewBox="0 0 16 16">
                                    <path d="M4.406 1.342A5.53 5.53 0 0 1 8 0c2.69 0 4.923 2 5.166 4.579C14.758 4.804 16 6.137 16 7.773 16 9.569 14.502 11 12.687 11H10a.5.5 0 0 1 0-1h2.688C13.979 10 15 8.988 15 7.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 2.825 10.328 1 8 1a4.53 4.53 0 0 0-2.941 1.1c-.757.652-1.153 1.438-1.153 2.055v.448l-.445.049C2.064 4.805 1 5.952 1 7.318 1 8.785 2.23 10 3.781 10H6a.5.5 0 0 1 0 1H3.781C1.708 11 0 9.366 0 7.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383z"/>
                                    <path d="M7.646 4.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 5.707V14.5a.5.5 0 0 1-1 0V5.707L5.354 7.854a.5.5 0 1 1-.708-.708l3-3z"/>
                                </svg>
                                <p class="mt-2 mb-0 fw-medium">click to upload or drag & drop</p>
                                <p class="text-secondary small">PNG, JPG, GIF up to 5MB</p>
                            </div>
                            <input type="file" class="d-none" id="profileImage" name="profile_image" accept="image/png, image/jpeg, image/gif" required onchange="updateFileLabel(this)">
                            <div id="file-feedback" class="mt-2 small text-success fw-medium"></div>
                        </div>

                        <script>
                        function updateFileLabel(input) {
                            const feedback = document.getElementById('file-feedback');
                            if (input.files.length > 0) {
                                feedback.innerHTML = '✅ selected: ' + input.files[0].name;
                            } else {
                                feedback.innerHTML = '';
                            }
                        }
                        </script>

                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-primary btn-lg px-5 py-3 btn-submit rounded-5">✨ generate my profile ✨</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>