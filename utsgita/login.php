<!DOCTYPE html>
<html>
<head>
    <title>Login - UTS Gita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary">
<div class="container mt-5">
    <div class="card col-md-4 mx-auto shadow">
        <div class="card-header bg-primary text-white text-center"><h4>Login User</h4></div>
        <div class="card-body">
            <form action="loginsubmit.php" method="post">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="pass" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>