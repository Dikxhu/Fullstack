<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$where  = [];
$params = [];

if ($search !== '') {
    $where[]          = 'm.course_title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[]          = 'm.category_id = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Courses m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

$sql = 'SELECT m.course_id, m.course_title, m.description, m.category_id, m.course_image'
     . $fromSql . $whereSql
     . ' ORDER BY m.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

$categories = $pdo->query('SELECT category_id, category_name FROM Categories ORDER BY category_name')->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LearnHub Student Learning Resource Platform">
    <title>LearnHub | Student Learning Platform</title>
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
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
                <li><a href="#about">About</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="add.php">Add Course</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <!-- PROFILE DROPDOWN -->
        <div class="profile-menu">

            <?php if (isset($_SESSION['user_id'])): ?>

                <button class="profile-btn" onclick="toggleProfileMenu()">
                    <span class="profile-avatar">
                        <?= strtoupper(substr(htmlspecialchars($_SESSION['username']), 0, 1)) ?>
                    </span>
                    <span class="profile-name"><?= htmlspecialchars($_SESSION['username']) ?></span>
                    <span class="profile-arrow">▾</span>
                </button>

                <div class="profile-dropdown" id="profileDropdown">
                    <div class="profile-dropdown-header">
                        <span class="profile-avatar-lg">
                            <?= strtoupper(substr(htmlspecialchars($_SESSION['username']), 0, 1)) ?>
                        </span>
                        <div>
                            <p class="profile-dropdown-name"><?= htmlspecialchars($_SESSION['username']) ?></p>
                            <p class="profile-dropdown-role">Member</p>
                        </div>
                    </div>
                    <ul class="profile-dropdown-links">
                        <li><a href="add.php">➕ Add Course</a></li>
                        <li><a href="logout.php">🚪 Logout</a></li>
                    </ul>
                </div>

            <?php else: ?>

                <button class="profile-btn" onclick="toggleProfileMenu()">
                    <span class="profile-avatar profile-avatar-guest">👤</span>
                    <span class="profile-name">Account</span>
                    <span class="profile-arrow">▾</span>
                </button>

                <div class="profile-dropdown" id="profileDropdown">
                    <div class="profile-dropdown-header">
                        <span class="profile-avatar-lg profile-avatar-guest">👤</span>
                        <div>
                            <p class="profile-dropdown-name">Guest</p>
                            <p class="profile-dropdown-role">Not logged in</p>
                        </div>
                    </div>
                    <ul class="profile-dropdown-links">
                        <li><a href="login.php">🔑 Login</a></li>
                        <li><a href="register.php">📝 Register</a></li>
                    </ul>
                </div>

            <?php endif; ?>

        </div>

    </div>
</header>


<main>

    <!-- HERO SECTION -->
    <section class="hero" id="home">
        <div class="container hero-content">

            <div class="hero-text">

                <span class="tag">YOUR DIGITAL LEARNING SPACE</span>

                <h1>
                    Learn Today,
                    <br>
                    <span>Lead Tomorrow.</span>
                </h1>

                <p>
                    Welcome to LearnHub! Discover quality learning
                    materials, educational videos, tutorials, and
                    resources to help you achieve academic success.
                </p>

                <div class="hero-buttons">
                    <a href="#courses" class="btn-primary">Explore Courses →</a>
                    <a href="#resources" class="btn-secondary">View Resources</a>
                </div>

                <div class="hero-stats">
                    <div>
                        <h3><?= $totalRecords ?>+</h3>
                        <p>Courses Available</p>
                    </div>
                    <div>
                        <h3><?= count($categories) ?>+</h3>
                        <p>Categories</p>
                    </div>
                    <div>
                        <h3>100%</h3>
                        <p>Learning Focus</p>
                    </div>
                </div>

            </div>

            <figure class="hero-image">
                <img src="Media/library.jpeg" alt="Students studying in a library">
                <figcaption>Learn together, grow together.</figcaption>
            </figure>

        </div>
    </section>


    <!-- MAIN LAYOUT -->
    <div class="container main-layout">

        <div class="main-content">

            <!-- COURSES SECTION -->
            <section class="section" id="courses">

                <div class="section-heading">
                    <div>
                        <span class="tag">WHAT YOU CAN LEARN</span>
                        <h2>Available Courses</h2>
                        <p>Choose a subject and start building your knowledge.</p>
                    </div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="add.php" class="view-link">+ Add Course</a>
                    <?php endif; ?>
                </div>

                <!-- SEARCH AND FILTER -->
                <form method="get" action="index.php" class="search-form">
                    <input
                        type="search"
                        name="q"
                        placeholder="Search courses..."
                        value="<?= htmlspecialchars($search) ?>"
                    >
                    <select name="filter">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option
                                value="<?= (int) $cat['category_id'] ?>"
                                <?= $filter == $cat['category_id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($cat['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Search</button>
                    <a href="index.php" class="btn-reset">Reset</a>
                </form>

                <p class="results-count">
                    <?= $totalRecords ?> course<?= $totalRecords !== 1 ? 's' : '' ?> found
                    <?php if ($search !== ''): ?>
                        for <strong><?= htmlspecialchars($search) ?></strong>
                    <?php endif; ?>
                </p>

                <!-- COURSE CARDS -->
                <div class="course-grid">

                    <?php if (!$courses): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($courses as $course): ?>

                        <article class="course-card">

                            <?php if (!empty($course['course_image'])): ?>
                                <img
                                    src="uploads/<?= rawurlencode($course['course_image']) ?>"
                                    alt="<?= htmlspecialchars($course['course_title']) ?>"
                                >
                            <?php else: ?>
                                <img
                                    src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600"
                                    alt="Course placeholder"
                                >
                            <?php endif; ?>

                            <div class="card-body">

                                <h3><?= htmlspecialchars($course['course_title']) ?></h3>

                                <p><?= htmlspecialchars($course['description'] ?? '') ?></p>

                                <div class="card-actions">
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <a href="edit.php?id=<?= (int) $course['course_id'] ?>">Edit</a>
                                        <a href="delete.php?id=<?= (int) $course['course_id'] ?>">Delete</a>
                                    <?php endif; ?>
                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <!-- PAGINATION -->
                <?php if ($totalPages > 1): ?>
                    <nav class="pagination">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php
                                $linkParams = ['page' => $i];
                                if ($search !== '') $linkParams['q']      = $search;
                                if ($filter !== '') $linkParams['filter'] = $filter;
                                $url = 'index.php?' . http_build_query($linkParams);
                            ?>
                            <a
                                href="<?= htmlspecialchars($url) ?>"
                                class="<?= $i === $page ? 'page-active' : '' ?>"
                            ><?= $i ?></a>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>

            </section>


            <!-- RESOURCES SECTION -->
            <section class="section" id="resources">

                <div class="section-heading">
                    <div>
                        <span class="tag">STUDY SMARTER</span>
                        <h2>Learning Resources</h2>
                        <p>Useful materials to support your academic journey.</p>
                    </div>
                </div>

                <div class="resource-grid">

                    <article class="resource-card">
                        <div class="resource-icon">📚</div>
                        <h3>Study Notes</h3>
                        <p>Organized notes and important concepts for different subjects.</p>
                        <a href="https://openstax.org/" target="_blank">Explore Notes →</a>
                    </article>

                    <article class="resource-card">
                        <div class="resource-icon">📝</div>
                        <h3>Practice Exercises</h3>
                        <p>Test your understanding through practice questions and exercises.</p>
                        <a href="https://www.khanacademy.org/" target="_blank">Practice Now →</a>
                    </article>

                    <article class="resource-card">
                        <div class="resource-icon">💻</div>
                        <h3>Online Tutorials</h3>
                        <p>Access step-by-step tutorials and practical learning guides.</p>
                        <a href="https://www.w3schools.com/" target="_blank">View Tutorials →</a>
                    </article>

                    <article class="resource-card">
                        <div class="resource-icon">📖</div>
                        <h3>Digital Library</h3>
                        <p>Discover free textbooks and educational reading materials.</p>
                        <a href="https://openlibrary.org/" target="_blank">Visit Library →</a>
                    </article>

                </div>

            </section>


            <!-- MULTIMEDIA SECTION -->
            <section class="section" id="media">

                <div class="section-heading">
                    <div>
                        <span class="tag">LEARN THROUGH MEDIA</span>
                        <h2>Multimedia Learning</h2>
                        <p>Learn through educational videos and audio lessons.</p>
                    </div>
                </div>

                <div class="media-card">
                    <h3>🎬 Featured Video Lesson</h3>
                    <p>Introduction to learning and technology.</p>
                    <video controls width="100%">
                        <source src="Media/lesson.mp4" type="video/mp4">
                        Your browser does not support video.
                    </video>
                </div>

                <div class="media-card audio-card">
                    <h3>🎧 Audio Learning Session</h3>
                    <p>Listen to an audio sample while studying.</p>
                    <audio controls>
                        <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>
                    <p class="small-note">Sample audio provided for demonstrating the audio player.</p>
                </div>

            </section>


            <!-- STUDY TIPS -->
            <section class="section" id="about">

                <div class="section-heading">
                    <div>
                        <span class="tag">STUDENT SUCCESS</span>
                        <h2>Effective Study Tips</h2>
                    </div>
                </div>

                <div class="tips-box">
                    <article>
                        <h3>01. Create a Study Schedule</h3>
                        <p>Organize your daily activities and dedicate time to each subject.</p>
                    </article>
                    <article>
                        <h3>02. Practice Regularly</h3>
                        <p>Review lessons and solve exercises to strengthen your understanding.</p>
                    </article>
                    <article>
                        <h3>03. Take Regular Breaks</h3>
                        <p>Give your mind time to rest and maintain your concentration.</p>
                    </article>
                </div>

            </section>

        </div>


        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-card welcome-card">
                <h3>👋 Welcome Student!</h3>
                <p>Your learning journey starts here. Explore resources and discover new knowledge every day.</p>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <p class="logged-in-user">Logged in as <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>
                    <a href="add.php" class="btn-primary">Add a Course</a>
                    <a href="logout.php" class="btn-secondary" style="margin-top:10px;">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-primary">Login</a>
                    <a href="register.php" class="btn-secondary" style="margin-top:10px;">Register</a>
                <?php endif; ?>
            </div>

            <div class="sidebar-card">
                <h3>📢 Latest Announcements</h3>
                <div class="announcement">
                    <span>DEC 01, 2026</span>
                    <h4>Welcome to LearnHub</h4>
                    <p>Explore our educational resources and begin learning.</p>
                </div>
                <div class="announcement">
                    <span>STUDY UPDATE</span>
                    <h4>New Study Materials</h4>
                    <p>Discover additional resources for your academic subjects.</p>
                </div>
            </div>

            <div class="sidebar-card">
                <h3>📌 Quick Links</h3>
                <ul class="quick-links">
                    <li><a href="https://scholar.google.com/" target="_blank">Google Scholar ↗</a></li>
                    <li><a href="https://www.wikipedia.org/" target="_blank">Wikipedia ↗</a></li>
                    <li><a href="https://www.coursera.org/" target="_blank">Coursera ↗</a></li>
                    <li><a href="https://www.edx.org/" target="_blank">edX ↗</a></li>
                </ul>
            </div>

            <div class="sidebar-card quote-card">
                <span>💡 DAILY MOTIVATION</span>
                <h3>"Education is the most powerful weapon which you can use to change the world."</h3>
                <p>— Nelson Mandela</p>
            </div>

        </aside>

    </div>


    <!-- GET STARTED / CTA SECTION -->
    <section class="cta-section">
        <div class="container">

            <?php if (isset($_SESSION['user_id'])): ?>

                <h2>Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>! 👋</h2>
                <p>You are logged in. Start adding and managing courses for your students.</p>
                <div class="cta-buttons">
                    <a href="add.php" class="btn-light">+ Add a Course</a>
                    <a href="logout.php" class="btn-light-outline">Logout</a>
                </div>

            <?php else: ?>

                <span class="tag" style="color: #f9d6ee;">GET STARTED</span>
                <h2>Ready to Start Learning?</h2>
                <p>
                    Create a free account to enroll in courses, track your progress,
                    and access exclusive learning materials.
                </p>
                <div class="cta-buttons">
                    <a href="register.php" class="btn-light">Create Free Account →</a>
                    <a href="login.php" class="btn-light-outline">Already have an account? Login</a>
                </div>

            <?php endif; ?>

        </div>
    </section>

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
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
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

<script>
function toggleProfileMenu() {
    const dropdown = document.getElementById('profileDropdown');
    dropdown.classList.toggle('open');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const menu = document.querySelector('.profile-menu');
    if (menu && !menu.contains(e.target)) {
        document.getElementById('profileDropdown').classList.remove('open');
    }
});
</script>

</body>
</html>
