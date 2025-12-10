<?php
session_start();
require_once "user.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['user'];


$eventsFile = "events.json";

if (!file_exists($eventsFile)) {
    file_put_contents($eventsFile, json_encode([]));
}

$allEvents = json_decode(file_get_contents($eventsFile), true);
if (!is_array($allEvents)) {
    $allEvents = [];
}

$editId = "";
$editTitle = "";
$editDate = "";
$editDesc = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {


    if (isset($_POST['create'])) {
        $title = trim($_POST['title']);
        $date = trim($_POST['date']);
        $desc = trim($_POST['description']);

        if ($title !== "" && $date !== "" && $desc !== "") {
            $allEvents[] = [
                "id"        => uniqid(),
                "username"  => $username,
                "title"     => htmlspecialchars($title),
                "date"      => htmlspecialchars($date),
                "description" => htmlspecialchars($desc)
            ];
        }

        file_put_contents($eventsFile, json_encode($allEvents, JSON_PRETTY_PRINT));
        header("Location: dashboard.php");
        exit;
    }

    if (isset($_POST['update'])) {
        foreach ($allEvents as &$event) {
            if ($event['id'] == $_POST['id'] && $event['username'] === $username) {
                $event['title'] = htmlspecialchars(trim($_POST['title']));
                $event['date'] = htmlspecialchars(trim($_POST['date']));
                $event['description'] = htmlspecialchars(trim($_POST['description']));
                break;
            }
        }

        file_put_contents($eventsFile, json_encode($allEvents, JSON_PRETTY_PRINT));
        header("Location: dashboard.php");
        exit;
    }

 
    if (isset($_POST['delete'])) {
        $allEvents = array_filter($allEvents, function ($e) use ($username) {
            return !($e['id'] == $_POST['id'] && $e['username'] === $username);
        });

        $allEvents = array_values($allEvents);

        file_put_contents($eventsFile, json_encode($allEvents, JSON_PRETTY_PRINT));
        header("Location: dashboard.php");
        exit;
    }

    if (isset($_POST['edit'])) {
        $editId = $_POST['id'];

        foreach ($allEvents as $ev) {
            if ($ev['id'] == $editId && $ev['username'] === $username) {
                $editTitle = $ev['title'];
                $editDate  = $ev['date'];
                $editDesc  = $ev['description'];
                break;
            }
        }
    }
}


$userEvents = array_filter($allEvents, function ($e) use ($username) {
    return $e['username'] === $username;
});


usort($userEvents, function($a, $b) {
    return strcmp($a['date'], $b['date']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - Event Planner</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Monospace font -->
<link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;600;700&display=swap" rel="stylesheet">

<style>

body {
    margin:0;
    padding:0;
    font-family:'Roboto Mono', monospace;
    background-image:url('hj.jpg');
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-color:#141e30;
    background-blend-mode: overlay;
    color:#fff;
}
.container {
    display:flex;
    min-height:90vh;
    gap:20px;
    padding:30px;
}
.sidebar {
    width:300px;
    padding:30px;
    background: #ffffff26;
    backdrop-filter: blur(15px);
    border:1px solid #ffffff40;
    border-radius:15px;
    display:flex;
    flex-direction:column;
    gap:20px;
}
.sidebar h2 {
    text-align:center;
    font-size:1.6rem;
    margin:0;
}
.sidebar p.lead {
    text-align:center;
    margin-top:-6px;
    color: #ffffffd9;
    font-size:0.95rem;
}

.sidebar form input,
.sidebar form textarea {
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:10px;
    border:none;
    background: #03000033;
    color:#fff;
    font-size:1rem;
}


.sidebar form textarea {
    width:100%;
    height:120px;
    padding:12px;
    margin-bottom:15px;
    border-radius:10px;
    border:none;
    background: #ffffff33;
    color:#fff;
    font-size:1rem;
    resize: none; 
}

.sidebar form textarea::placeholder {
    color: #ffffffb3;
}

/* Buttons */
.sidebar button {
    padding:12px;
    background: linear-gradient(135deg,#ff7f00,#ffae63);
    border:none;
    border-radius:10px;
    font-weight:bold;
    color:#000;
    cursor:pointer;
    transition:0.3s;
}

.sidebar button:hover {
    background: linear-gradient(135deg,#ffae63,#ffc87c);
}

/* Cancel link styled like a button */
.cancel-link {
    display:inline-block;
    margin-left:8px;
    padding:12px;
    background: #ffffff17;
    border-radius:10px;
    color:#fff;
    text-decoration:none;
    font-weight:600;
    border:1px solid #ffffff0f;
}

/* LOGOUT */
.logout-box { margin-top: auto; }
.logout-btn {
    padding:12px;
    background: linear-gradient(135deg, #8da213ff, #5ecb1aff);
    border:none;
    border-radius:10px;
    font-weight:bold;
    color:#000;
    cursor:pointer;
    transition:0.3s;
}
.logout-btn:hover {
    background: linear-gradient(135deg, #ff8080, #ffb4b4);
}

/* ----- Main Table ----- */
.main {
    flex:1;
    overflow-x:auto;
}
.event-table {
    width:100%;
    border-collapse: collapse;
    background: #ffffff1a;
    border-radius: 10px;
    overflow: hidden;
}
.event-table th,
.event-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ffffff33;
    text-align: left;
}
.event-table th {
    background: rgba(255,255,255,0.25);
    font-weight: bold;
}
.event-table td.description {
    max-width: 300px;
    white-space: normal;
    word-wrap: break-word;
    max-height: 90px;
    overflow-y: auto; 
}


.event-table a.action,
.event-table button.action {
    padding:6px 10px;
    background:#ffae63;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    color:#000;
    margin-right:6px;
}
.event-table a.action:hover,
.event-table button.action:hover { background:#ffc87c; }


.notice {
    margin-bottom:12px;
    color: rgba(255,255,255,0.9);
}
</style>
</head>
<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Welcome back, <?= htmlspecialchars($username) ?>!</h2>  
        <p class="lead">Ready to plan something awesome?</p>

        <form method="POST" novalidate>
            <input type="hidden" name="id" value="<?= $editId ?>">
            <input type="text" name="title" placeholder="Event Title" value="<?= $editTitle ?>" required>
            <input type="date" name="date" value="<?= $editDate ?>" required>
            <textarea name="description" placeholder="Write a short description of your event (what, where, who)..." rows="4" required><?= $editDesc ?></textarea>

            <?php if ($editId): ?>
                <button type="submit" name="update">Save Changes</button>
                <a href="dashboard.php" class="cancel-link">Cancel Editing</a>
            <?php else: ?>
                <button type="submit" name="create">Add Event</button>
            <?php endif; ?>
        </form>

        <!-- LOGOUT -->
        <div class="logout-box">
            <form method="POST" action="logout.php">
                <button type="submit" name="logout" class="logout-btn">Sign Out</button>
            </form>
        </div>
    </div>

    <!-- Main Section -->
    <div class="main">
        <?php if (count($userEvents) === 0): ?>
            <p class="notice">You don’t have any events yet. Start planning your first one — add details on the left and hit “Add Event”.</p>
        <?php else: ?>
            <p class="notice">Here are your upcoming events. Click <strong>Edit</strong> to change details, or <strong>Delete</strong> to remove an event.</p>

            <table class="event-table" aria-describedby="eventList">
                <thead>
                    <tr>
                        <th>Event Title</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($userEvents as $event): ?>
                    <tr>
                        <td><?= htmlspecialchars($event['title']) ?></td>
                        <td><?= htmlspecialchars($event['date']) ?></td>
                        <td class="description"><?= htmlspecialchars($event['description']) ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $event['id'] ?>">
                                <button type="submit" name="edit" class="action">Edit</button>
                            </form>

                            <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this event?');">
                                <input type="hidden" name="id" value="<?= $event['id'] ?>">
                                <button type="submit" name="delete" class="action">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
