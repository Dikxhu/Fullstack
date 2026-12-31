<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, course_title, description, course_image
     FROM Courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$title       = $record['course_title'];
$description = $record['description'] ?? '';
$errors      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title       = trim($_POST['course_title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '' || strlen($title) > 150) {
        $errors[] = 'Course title is required and must be within 150 characters.';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime      = null;
    $file      = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET course_title = :title,
                     description  = :description,
                     course_image = COALESCE(:image, course_image)
                 WHERE course_id  = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description !== '' ? $description : null,
                'image'       => $imageFile,
                'id'          => $id,
            ]);

            if ($imageFile !== null && !empty($record['course_image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['course_image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LearnHub Student Learning Resource Platform">
    <title>Edit Course | LearnHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<header class="header">
    <div class="container navbar">

        <a href="index.php" class="logo">Learn<span>Hub.</span></a>

        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#courses">Courses</a></li>
                <li><a href="index.php#resources">Resources</a></li>
                <li><a href="index.php#media">Media</a></li>
                <li><a href="index.php#about">About</a></li>
            </ul>
        </nav>

        <a href="add.php" class="nav-btn">Add Course</a>
        <a href="logout.php" class="nav-btn">Logout</a>

    </div>
</header>


<main>

    <div class="container form-layout">

        <div class="form-main">

            <div class="section-heading">
                <div>
                    <span class="tag">MANAGE COURSES</span>
                    <h2>Edit Course</h2>
                    <p>Update the course details below.</p>
                </div>
            </div>

            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <div class="form-card">

                <form method="post" enctype="multipart/form-data">

                    <div class="form-group">
                        <label for="course_title">Course Title</label>
                        <input
                            type="text"
                            id="course_title"
                            name="course_title"
                            value="<?= htmlspecialchars($title) ?>"
                            placeholder="Enter course title"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            placeholder="Enter course description"
                        ><?= htmlspecialchars($description) ?></textarea>
                    </div>

                    <div class="form-group">
                        <?php if (!empty($record['course_image'])): ?>
                            <div class="current-image">
                                <p>Current Image:</p>
                                <img
                                    src="uploads/<?= rawurlencode($record['course_image']) ?>"
                                    alt="Current course image"
                                >
                            </div>
                        <?php endif; ?>
                        <label for="file">
                            <?= !empty($record['course_image']) ? 'Replace Image' : 'Image' ?>
                            (JPG, PNG or WEBP, maximum 2 MB)
                        </label>
                        <input
                            type="file"
                            id="file"
                            name="file"
                            accept="image/jpeg,image/png,image/webp"
                        >
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Save Changes</button>
                        <a href="index.php" class="btn-cancel">Cancel</a>
                    </div>

                </form>

            </div>

        </div>


        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-card welcome-card">
                <h3>✏️ Editing</h3>
                <p>You are editing <strong><?= htmlspecialchars($record['course_title']) ?></strong>. Changes are saved immediately on submit.</p>
            </div>

            <div class="sidebar-card">
                <h3>📌 Quick Links</h3>
                <ul class="quick-links">
                    <li><a href="index.php">← Back to Courses</a></li>
                    <li><a href="add.php">+ Add New Course</a></li>
                    <li><a href="delete.php?id=<?= (int) $id ?>">🗑 Delete this Course</a></li>
                </ul>
            </div>

            <div class="sidebar-card quote-card">
                <span>💡 DAILY MOTIVATION</span>
                <h3>"The beautiful thing about learning is that no one can take it away from you."</h3>
                <p>— B.B. King</p>
            </div>

        </aside>

    </div>

</main>


<!-- FOOTER -->
<footer class="footer">

    <div class="container footer-grid">

        <div>
            <a href="index.php" class="logo footer-logo">Learn<span>Hub.</span></a>
            <p>Your digital companion for knowledge, creativity, and academic success.</p>
        </div>

        <div>
            <h3>Quick Navigation</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#courses">Courses</a></li>
                <li><a href="index.php#resources">Resources</a></li>
                <li><a href="index.php#media">Media</a></li>
            </ul>
        </div>

        <div>
            <h3>Learning Websites</h3>
            <ul>
                <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
                <li><a href="https://www.khanacademy.org/" target="_blank">Khan Academy</a></li>
                <li><a href="https://www.coursera.org/" target="_blank">Coursera</a></li>
                <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
            </ul>
        </div>

    </div>

    <div class="copyright">
        <p>© 2026 LearnHub. All Rights Reserved. | Student Learning Resource Platform</p>
    </div>

</footer>

</body>
</html>
