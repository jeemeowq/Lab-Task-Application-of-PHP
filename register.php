<?php
session_start();

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = trim($_POST['name']);
    $age     = trim($_POST['age']);
    $email   = trim($_POST['email']);
    $address = trim($_POST['address']);
    $date    = trim($_POST['date_diagnosed']);
    $doctor  = trim($_POST['doctor']);
    $disease = trim($_POST['disease']);

    if (empty($name) || empty($age) || empty($email) || empty($address) || empty($date) || empty($doctor) || empty($disease)) {
        $error = "All fields are required!";
    } else {
        $_SESSION['user'] = [
            'name'    => $name,
            'age'     => $age,
            'email'   => $email,
            'address' => $address,
            'date'    => $date,
            'doctor'  => $doctor,
            'disease' => $disease
        ];
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register to Health Guard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0">
                    <div class="card-header text-white bg-primary">
                        <h3 class="mb-0 text-center">Health Guard - Register</h3>
                    </div>
                    <div class="card-body">
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                        <form method="POST" action="register.php">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Age</label>
                                <input type="number" name="age" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Date Diagnosed</label>
                                <input type="date" name="date_diagnosed" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Doctor's Name</label>
                                <input type="text" name="doctor" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Disease</label>
                                <input type="text" name="disease" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Register</button>
                        </form>
                        <p class="mt-3 text-center">Already registered? <a href="login.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>