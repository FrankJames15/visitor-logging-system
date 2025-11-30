<?php
session_start();
$err_msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'] ?? '';

    $conn = @new mysqli(
        'localhost',
        $username,
        $password,
        'visitor_loggin_db'
    );

    if ($conn->connect_errno) {
        $err_msg = "Invalid username or password.";
    } else {
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;
        $err_msg = null;
        header("Location: ./pages/dashboard.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    $title = 'Log-in';
    include './includes/head.php' ?>
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body class="bg-body-secondary pt-5">
    <?php if ($err_msg): ?>
        <div class="container">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($err_msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>
    <main class="d-flex align-content-center mt-1  p-4 mx-auto ">
        <form action="<?= $_SERVER['PHP_SELF'] ?>"
            method="POST"
            class="shadow-sm rounded-4 mx-auto p-4 bg-white ">
            <div class="d-flex flex-column  gap-2">
                <h3 class="text-center">Sign-in</h3>
                <label for="username" class="form-label">Username
                    <input required id="username" name='username' class="form-control">
                </label>
                <label for="password" class="form-label">Password
                    <input type='text' id='password' name='password' type="password" class="form-control">
                </label>
                <div class="row gap-2 pt-1 px-3">
                    <button
                        type="reset"
                        class="col btn btn-outline-secondary btn-sm">Reset</button>
                    <button
                        type="submit"
                        class="col btn btn-secondary btn-sm">Log-in</button>
                </div>
            </div>
        </form>
    </main>
</body>

</html>