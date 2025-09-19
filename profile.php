<?php
session_start();
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile - Health Guard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white text-center">
                        <h3 class="mb-0">Health Guard - Profile</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_GET['view']) && $_GET['view'] == 'details'): ?>
                            <h5 class="text-center mb-3">Patient Details</h5>
                            <ul class="list-group">
                                <li class="list-group-item"><strong>Full Name:</strong> <?= htmlspecialchars($user['name']) ?></li>
                                <li class="list-group-item"><strong>Age:</strong> <?= htmlspecialchars($user['age']) ?></li>
                                <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></li>
                                <li class="list-group-item"><strong>Address:</strong> <?= htmlspecialchars($user['address']) ?></li>
                                <li class="list-group-item"><strong>Date Diagnosed:</strong> <?= htmlspecialchars($user['date']) ?></li>
                                <li class="list-group-item"><strong>Doctor’s Name:</strong> <?= htmlspecialchars($user['doctor']) ?></li>
                                <li class="list-group-item"><strong>Disease:</strong> <?= htmlspecialchars($user['disease']) ?></li>
                            </ul>
                        <?php else: ?>
                            <p>No details to show.</p>
                        <?php endif; ?>
                        <div class="text-center mt-3">
                            <a href="logout.php" class="btn btn-danger">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>