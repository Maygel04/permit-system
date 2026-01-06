<?php
include("../config/db.php");

$msg = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    $u = mysqli_fetch_assoc($q);

    if($u && password_verify($pass,$u['password'])){
        $_SESSION['user'] = $u;

        if($u['role']=='admin') header("Location: ../admin/dashboard.php");
        if($u['role']=='officer') header("Location: ../officer/dashboard.php");
        if($u['role']=='applicant') header("Location: ../applicant/dashboard.php");
    } else {
        $msg = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card mx-auto" style="max-width:420px;">
<div class="card-body">

<h4 class="text-center">Login</h4>

<?php if($msg!=""){ ?>
<div class="alert alert-danger"><?= $msg ?></div>
<?php } ?>

<form method="POST">

<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>

<div class="input-group mb-2">
<input type="password" id="pass" name="password" class="form-control" placeholder="Password" required>
<span class="input-group-text" onclick="toggle()">👁</span>
</div>

<button name="login" class="btn btn-success w-100">
Login
</button>

<p class="text-center mt-2">
<a href="register.php">Create account</a>
</p>

</form>

</div>
</div>
</div>

<script>
function toggle(){
 let p = document.getElementById("pass");
 p.type = p.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
