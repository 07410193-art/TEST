<?php
session_start();
if (!isset($_SESSION['user_data'])) {
    header("Location: ../index.php");
    exit;
}

$user = $_SESSION['user_data'];

$userType = $user['type'] ?? null;

$isFaculty = ($userType === 'faculty');
$isStudent = ($userType === 'student');
$isGuest   = (!$isFaculty && !$isStudent);
?>

<!DOCTYPE html>
<html>
<head>
<title>Calendar</title>
<link rel="stylesheet" href="../../assets/CSS/calendar.css">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

</head>

<body>

<div class="sidebar">
    <h2>Dashboard</h2>
    <div class="nav">
        <a href="../../index.php">Home</a>
        <a href="calendar.php">Course Calendar</a>
        <a href="announcements.php">Announcements</a>
        <a href="classwork.php">Classwork</a>
        <a href="people.php">People</a>

        <?php if ($isFaculty): ?>
            <a href="faculty_students.php">Master Student List</a>
        <?php endif; ?>
    </div>
</div>

<div class="main">

    <div class="topbar">
        <h2>Calendar</h2>

        <div>
            <span><?= htmlspecialchars($user['username'] ?? 'User') ?></span>
            <form method="POST" action="../../src/Helpers/Logout.php" style="display:inline;">
                <button class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="card">
        <?php if ($isFaculty): ?>
            <button class="add-btn " onclick="openModal()">+ Add Event</button>
        <?php endif; ?>

        <div id="calendar"></div>
    </div>

</div>

<!-- Modal -->
<div class="modal" id="eventModal">
    <div class="modal-content">
        <h3>Add Event</h3>
        <input type="text" id="eventTitle" placeholder="Event Title"><br><br>
        <input type="date" id="eventDate"><br><br>
        <button onclick="addEvent()">Save</button>
        <button onclick="closeModal()">Cancel</button>
    </div>
</div>

<script>
let calendar;

document.addEventListener('DOMContentLoaded', function () {

    const calendarEl = document.getElementById('calendar');

    calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 600,

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        events: "get_events.php"
    });

    calendar.render();
});

// -------------------- MODAL --------------------

function openModal() {
    const modal = document.getElementById('eventModal');
    modal.style.display = 'flex'; // IMPORTANT instead of block
}

function closeModal() {
    const modal = document.getElementById('eventModal');
    modal.style.display = 'none';

    document.getElementById('eventTitle').value = "";
    document.getElementById('eventDate').value = "";
}

// close modal when clicking outside
document.getElementById('eventModal').addEventListener('click', function (event) {
    if (event.target === this) {
        closeModal();
    }
});

// -------------------- SAVE EVENT --------------------


</script>

</body>
</html>