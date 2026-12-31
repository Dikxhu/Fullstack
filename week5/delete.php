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
    'SELECT course_id, course_title, course_image FROM Courses WHERE course_id = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $del = $pdo->prepare('DELETE FROM Courses WHERE course_id = :id');
        $del->execute(['id' => $id]);

        if (!empty($record['course_image'])) {
            $path = __DIR__ . '/uploads/' . basename($record['course_image']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. Please try again.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LearnHub Student Learning Resource Platform">
    <title>Delete Course | LearnHub</title>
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
                    <h2>Delete Course</h2>
                    <p>Please confirm you want to remove this course.</p>
                </div>
            </div>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <div class="confirm-box">

                <?php if (!empty($record['course_image'])): ?>
                    <div class="current-image">
                        <img
                            src="uploads/<?= rawurlencode($record['course_image']) ?>"
                            alt="<?= htmlspecialchars($record['course_title']) ?>"
                        >
                    </div>
                <?php endif; ?>

                <p>Are you sure you want to delete
                    <strong><?= htmlspecialchars($record['course_title']) ?></strong>?
                </p>

                <p class="confirm-warning">This action cannot be undone.</p>

                <form method="post">
                    <button type="submit" class="btn-delete">Yes, Delete</button>
                    <a href="index.php" class="btn-cancel">Cancel</a>
                </form>

            </div>

        </div>

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-card welcome-card">
                <h3>⚠️ Warning</h3>
                <p>Deleting a course is permanent. All associated data including the image will be removed.</p>
            </div>

            <div class="sidebar-card">
                <h3>📌 Quick Links</h3>
                <ul class="quick-links">
                    <li><a href="index.php">← Back to Courses</a></li>
                    <li><a href="edit.php?id=<?= (int) $id ?>">✏️ Edit instead</a></li>
                    <li><a href="add.php">+ Add New Course</a></li>
                </ul>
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