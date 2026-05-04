/**
 * @file index.php
 * @brief Main entry point for the Learning Management System (LMS) dashboard.
 * 
 * This file handles user authentication, course management, and renders the dashboard UI.
 * It includes session management, role-based access control, and form handling for actions
 * like registration, login, creating classes, and joining classes. The UI is built with HTML,
 * CSS, and PHP for dynamic content rendering.
 * 
 * Key features:
 * - Role system: Determines if the user is a faculty, student, or guest.
 * - Course system: Retrieves and displays courses based on user role.
 * - Handlers: Processes POST requests for various actions.
 * - UI: Sidebar navigation, topbar, modals for forms, and responsive design.
 * 
 * Dependencies:
 * - Composer autoload for classes.
 * - Environment variables from .env file.
 * - Database connection via Database class.
 * - Controllers: UserController, CourseController.
 * - Models: UserModel.
 * 
 * @author [Your Name or Team]
 * @version 1.0
 * @date [Current Date]
 */

/**
 * @section Role System
 * 
 * This section determines the user's role based on session data.
 * - $user: Retrieves user data from session.
 * - $userType: Extracts the user type (faculty, student, or null for guest).
 * - $isFaculty: Boolean flag if user is faculty.
 * - $isStudent: Boolean flag if user is student.
 * - $isGuest: Boolean flag if user is neither faculty nor student (guest).
 * 
 * Purpose: Controls access to features and UI elements based on user role.
 */

/**
 * @section Course System
 * 
 * This section handles course-related data retrieval.
 * - $courses: Retrieves all courses via CourseController->getCourses().
 * - If user is student, $joinedCourses: Retrieves courses the student has joined via CourseController->getJoinedCourses($user['id']).
 * 
 * Purpose: Prepares course data for display in the UI, filtered by role.
 */

/**
 * @section Handler
 * 
 * This section processes POST requests based on the 'action' parameter.
 * It handles various actions like registration, login, creating classes, and joining classes.
 * After processing, it sets session messages and redirects to prevent form resubmission.
 * 
 * Actions handled:
 * - register: Validates and registers a new user.
 * - login: Validates login credentials and sets session data.
 * - create_class: Creates a new class (faculty only).
 * - join_class: Allows a student to join a class using a code.
 * 
 * Purpose: Central logic for form submissions and business operations.
 */

/**
 * @subsection register Action Handler
 * 
 * Handles user registration.
 * - Collects form data: username, password, first_name, last_name, email, confirm_password, type.
 * - Calls UserController->register($data) to process registration.
 * - On success: Sets success message in session.
 * - On failure: Sets error messages in session.
 * 
 * Purpose: Creates a new user account with validation.
 */

/**
 * @subsection login Action Handler
 * 
 * Handles user login.
 * - Collects form data: username, password.
 * - Calls UserController->loginValidate($data) to authenticate.
 * - On success: Sets user data and type in session, sets success message.
 * - On failure: Sets error messages in session.
 * 
 * Purpose: Authenticates user and starts session.
 */

/**
 * @subsection create_class Action Handler
 * 
 * Handles class creation (faculty only, though check is not enforced here).
 * - Collects form data: name, section.
 * - Calls CourseController->createClass($data) to create the class.
 * - On success: Sets success message in session.
 * - On failure: Sets error messages in session.
 * 
 * Purpose: Allows faculty to create new courses.
 */

/**
 * @subsection join_class Action Handler
 * 
 * Handles student joining a class.
 * - Checks if user is student; if not, sets error.
 * - Collects form data: code, and user ID from session.
 * - Calls CourseController->joinClass($code, $userID) to join.
 * - On success: Sets success message in session.
 * - On failure: Sets error messages in session.
 * 
 * Purpose: Enables students to enroll in courses using a class code.
 */

/**
 * @section HTML and UI
 * 
 * The rest of the file is HTML structure with embedded PHP for dynamic content.
 * - Sidebar: Navigation links based on user role.
 * - Topbar: Displays title and user info or login/register buttons.
 * - Feedback: Shows success/error messages from session.
 * - Faculty View: Buttons for creating/deleting classes, displays all courses.
 * - Student View: Form to join class, displays joined courses.
 * - Modals: Forms for creating class, login, and registration.
 * 
 * CSS is embedded for styling, including responsive design and animations.
 * 
 * Purpose: Renders the user interface for the LMS dashboard.
 */
<?php
session_start();
require_once "./vendor/autoload.php";

use App\Helpers\Database;
use App\Helpers\EnvParser;
use App\Controllers\UserController;
use App\Controllers\CourseController;
use App\Models\UserModel;

$env = (new EnvParser())->load(__DIR__ . '/.env');
$db = Database::getInstance();
$controller = new UserController($db);
$courseController = new CourseController($db);
$userModel = new UserModel($db);


# ========================= ROLE SYSTEM =========================
$user = $_SESSION['user_data'] ?? null;
$userType = $user['type'] ?? null;

$isFaculty = ($userType === 'faculty');
$isStudent = ($userType === 'student');
$isGuest   = (!$isFaculty && !$isStudent);

# ========================= COURSE SYSTEM =========================
$courses = $courseController->getCourses();

if ($isStudent) {
    $joinedCourses = $courseController->getJoinedCourses($user['id']);
};

# ========================= HANDLER =========================
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $action = $_POST['action'] ?? '';

    if ($action === 'register') {

        $data = [
            "username" => $_POST["username"] ?? '',
            "password" => $_POST["password"] ?? '',
            "first_name" => $_POST["first_name"] ?? '',
            "last_name" => $_POST["last_name"] ?? '',
            "email" => $_POST["email"] ?? '',
            "confirm_password" => $_POST["confirm_password"] ?? '',
            "type" => $_POST["type"] ?? 'guest'
        ];

        $result = $controller->register($data);

        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = implode("<br>", $result['errors']);
        }
    }

    if ($action === 'login') {

        $data = [
            "username" => $_POST["username"] ?? '',
            "password" => $_POST["password"] ?? '',
        ];

        $result = $controller->loginValidate($data);

        if ($result['success']) {
            $_SESSION['user_data'] = $result['data'];
            $_SESSION['user_type'] = $result['data']['type'] ?? 'guest';
            $_SESSION['success'] = "Login successful! Welcome " . $result['data']['username'];
        } else {
            $_SESSION['error'] = implode("<br>", $result['errors']);
        }
    }

    if ($action === 'create_class') {
        $data = [
            "name" => $_POST["name"] ?? '',
            "section" => $_POST["section"] ?? '',
        ];

        $result = $courseController->createClass($data);

        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = implode("<br>", $result['errors']);
        }
    }

    if ($action === 'join_class') {

        if ($isStudent) {
            $code = $_POST['code'] ?? '';
            $userID = $user['id'] ?? 0;

            $result = $courseController->joinClass($code,$userID);

            if ($result['success']) {
                $_SESSION['success'] = $result['message'];
            } else {
                $_SESSION['error'] = implode("<br>", $result['errors']);
            }
        } else {
            $_SESSION['error'] = 'Only students can join classes.';
        }
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Classroom Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", sans-serif;
}

body {
    display: flex;
    background: #f1f4f9;
    color: #2c3e50;
}

.sidebar {
    width: 260px;
    height: 100vh;
    background: linear-gradient(180deg, #2c3e50, #1f2a36);
    color: white;
    padding: 25px;
    box-shadow: 4px 0 12px rgba(0,0,0,0.1);
}

.sidebar h2 {
    margin-bottom: 25px;
    font-size: 22px;
}

.nav {
    display: flex;
    flex-direction: column;
    margin-top: 20px;
    gap: 8px;
}

.nav a {
    display: block;
    padding: 12px 10px;
    border-radius: 8px;
    text-decoration: none;
    color: white;
    transition: 0.2s;
    font-size: 14px;
}

.nav a:hover {
    background: rgba(255,255,255,0.12);
    transform: translateX(3px);
}

.main {
    flex: 1;
    padding: 30px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 15px 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 25px;
}

.topbar h2 {
    font-size: 20px;
}

.btn, .login-btn, .logout-btn {
    padding: 10px 14px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: 0.2s;
}

.btn {
    background: #3498db;
    color: white;
}

.btn:hover {
    background: #2980b9;
}

.profile {
    display: flex;
    align-items: center;
    gap: 12px;
}

.username {
    font-weight: 600;
    color: #2c3e50;
}

.login-btn {
    background: #2ecc71;
    color: white;
}

.login-btn:hover {
    background: #18753f;
}

.logout-btn {
    background: #e74c3c;
    color: white;
}

.logout-btn:hover { 
    background: #7a1e15;
}

.classes {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 18px;
    margin-top: 10px;
    border-radius: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    transition: 0.2s;
}

.card:hover {
    transform: translateY(-3px);
}

.card h3 {
    margin-bottom: 8px;
}

.join-class {
    margin: 20px 0;
    display: flex;
    gap: 10px;
}

.join-class input {
    flex: 1;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.activities {
    background: white;
    padding: 18px;
    border-radius: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

.activity {
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}

.modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(3px);
}

.modal-content {
    background: white;
    padding: 25px;
    width: 350px;
    margin: 120px auto;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.modal input {
    width: 100%;
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.role-group {
    display: flex;
    gap: 20px;
    margin-bottom: 10px;
}

.role-option {
    display: flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    font-size: 14px;
}

.feedback {
    padding: 14px 18px;
    border-radius: 10px;
    margin-bottom: 15px;
    font-size: 14px;
    font-weight: 500;
    position: relative;
    animation: slideDown 0.3s ease;
}

.feedback.success {
    background: #eafaf1;
    color: #1e8449;
    border-left: 5px solid #2ecc71;
}

.feedback.error {
    background: #fdecea;
    color: #922b21;
    border-left: 5px solid #e74c3c;
}

.feedback .close-btn {
    position: absolute;
    right: 12px;
    top: 8px;
    cursor: pointer;
    font-weight: bold;
    font-size: 16px;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

</style>
</head>

<body>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar">
    <h2>Dashboard</h2>

    <div class="nav">

        <a href="index.php">Home</a>

        <?php if(!$isGuest): ?>
            <a href="assets/pages/calendar.php">Course Calendar</a>
            <a href="assets/pages/announcements.php">Announcements</a>
            <a href="assets/pages/classwork.php">Classwork</a>
            <a href="assets/pages/people.php">People</a>
        <?php endif; ?>

        <?php if ($isFaculty): ?>
            <a href="assets/pages/student.php">Master Student List</a>
        <?php endif; ?>

    </div>
</div>

<!-- ================= MAIN ================= -->
<div class="main">

    <div class="topbar">
        <h2>Learning Management System</h2>

        <?php if ($isGuest): ?>
            <div>
                <span>Guest</span>
                <button class="login-btn" onclick="document.getElementById('register-modal').style.display='block'">
                    Register
                </button>
                <button class="login-btn" onclick="document.getElementById('login-modal').style.display='block'">
                    Login
                </button>
            </div>
        <?php else: ?>
            <div class="profile">

                <span class="username">
                    <?= htmlspecialchars($user['username'] ?? 'User') ?>
                </span>

                <form method="POST" action="src/Helpers/Logout.php">
                    <button class="logout-btn">Logout</button>
                </form>

            </div>
        <?php endif; ?>

    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="feedback success">
            <span class="close-btn" onclick="this.parentElement.style.display='none'">&times;</span>
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="feedback error">
            <span class="close-btn" onclick="this.parentElement.style.display='none'">&times;</span>
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <!-- ================= FACULTY VIEW ================= -->
    <?php if ($isFaculty): ?>

        <button class="btn" onclick="document.getElementById('modal').style.display='block'">
            Create Class
        </button>
        <button class="btn" onclick="document.getElementById('modal').style.display='block'">
            Delete Class
        </button>

        <div class="classes">
            <?php if (empty($courses)): ?>
                <p>No courses available.</p>
            <?php else: ?>
                <?php foreach ($courses as $course): ?>
                    <div class="card">
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($course['name']); ?></p>
                        <p><strong>Section:</strong> <?php echo htmlspecialchars($course['section']); ?></p>
                        <p><strong>Code:</strong> <?php echo htmlspecialchars($course['code']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    <?php endif; ?>
    <!-- ================= STUDENT VIEW ================= -->
    <?php if ($isStudent): ?>

        <form method="POST" class="join-class">
            <input type="hidden" name="action" value="join_class">
            <h3>Join Class</h3>
            <input type="text" name="code" placeholder="Enter Class Code" required>
            <button class="btn">Join Class</button>
        </form>

        <?php if (empty($joinedCourses)): ?>
            <p>No courses available.</p>
        <?php else: ?>
            <?php foreach ($joinedCourses as $course): ?>
                <div class="card">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($course['name']); ?></p>
                    <p><strong>Section:</strong> <?php echo htmlspecialchars($course['section']); ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    <?php endif; ?>

</div>

<!-- ================= CREATE CLASS MODAL ================= -->
<div id="modal" class="modal">
    <div class="modal-content">
        <form method="POST">
            <input type="hidden" name="action" value="create_class">
            <h3>Create Class</h3>
            <input type="text" name="name" placeholder="Subject Name" required>
            <input type="text" name="section" placeholder="Section" required>
            <button class="btn">Create</button>
            <button class="btn" onclick="document.getElementById('modal').style.display='none'">Close</button>
        </form>
    </div>
</div>

<!-- ================= LOGIN MODAL ================= -->
<div id="login-modal" class="modal">
    <div class="modal-content">
        <h3>USER LOGIN</h3>

        <form method="POST">
            <input type="hidden" name="action" value="login">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button class="btn">Login</button>
            <button class="btn" onclick="document.getElementById('login-modal').style.display='none'">
                Close
            </button>
        </form>
    </div>
</div>

<!-- ================= REGISTER MODAL ================= -->
<div id="register-modal" class="modal">
    <div class="modal-content">

        <form id="registrationForm" method="POST">
            <input type="hidden" name="action" value="register">

            <h2>Register</h2>
            <input type="text" 
                    name="username" 
                    id="username" 
                    placeholder="Enter your username (min. 3 characters)"
                    required
                    pattern="[a-zA-Z][a-zA-Z0-9_.]*"
                    title="Username must start with a letter and can only contain letters, numbers, underscores and dots">
            <div id="usernameStatus" class="username-status"></div>

            <input type="text"
                    name="first_name"
                    id="first_name"
                    placeholder="First Name"
                    required>

            <input type="text"
                    name="last_name"
                    id="last_name"
                    placeholder="Last Name"
                    required>

            <input type="email" name="email" id="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>

            
            <div class="role-group">
                <label class="role-option">
                    <input type="radio" name="type" value="student" checked>
                    <span>Student</span>
                </label>

                <label class="role-option">
                    <input type="radio" name="type" value="faculty">
                    <span>Faculty</span>
                </label>
            </div>
            <button class="btn">Register</button>
            <button class="btn" onclick="document.getElementById('register-modal').style.display='none'">
                Close
            </button>
        </form>
    </div>
</div>
</body>

</html>