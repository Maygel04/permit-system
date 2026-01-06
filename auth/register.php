<?php
include("../config/db.php");

$msg = "";
$success = false;

if(isset($_POST['register'])){

    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? '';

    // ROLE REQUIRED
    if($role == ''){
        $msg = "Please select a role.";
    }

    // PASSWORD COMPLEXITY
    elseif(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $password)){
        $msg = "Password does not meet complexity requirements.";
    }

    else {

        // CHECK EMAIL DUPLICATE
        $checkEmail = mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");
        if(mysqli_num_rows($checkEmail) > 0){
            $msg = "Email already registered.";
        }

        else {

            // LIMIT ADMIN & OFFICER TO ONE ACCOUNT
            if(in_array($role, ['admin','officer'])){
                $checkRole = mysqli_query($conn,"SELECT id FROM users WHERE role='$role'");
                if(mysqli_num_rows($checkRole) > 0){
                    $msg = ucfirst($role)." account already exists.";
                }
            }

            if($msg == ""){
                $hash = password_hash($password, PASSWORD_DEFAULT);

                mysqli_query($conn,"
                    INSERT INTO users (fullname,email,password,role)
                    VALUES ('$fullname','$email','$hash','$role')
                ");

                $success = true;
                $msg = "Registration successful. You may now login.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Account</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
ul li{ margin-bottom:4px; }
</style>
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="card mx-auto shadow" style="max-width:430px;">
<div class="card-body">

<h4 class="text-center mb-3">Create Account</h4>

<?php if($msg!=""){ ?>
<div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>">
<?= $msg ?>
</div>
<?php } ?>

<form method="POST">

<input class="form-control mb-2"
       name="fullname"
       placeholder="Full Name"
       required>

<input class="form-control mb-2"
       type="email"
       name="email"
       placeholder="Email Address"
       required>

<!-- ROLE -->
<select name="role" class="form-select mb-2" required>
  <option value="">Select Role</option>
  <option value="applicant">Applicant</option>
  <option value="officer">Screening Officer</option>
  <option value="admin">Administrator</option>
</select>

<!-- PASSWORD -->
<div class="input-group mb-2">
<input type="password"
       id="password"
       name="password"
       class="form-control"
       placeholder="Password"
       onkeyup="checkPassword()"
       required>
<span class="input-group-text" style="cursor:pointer" onclick="togglePass()">👁</span>
</div>

<!-- PASSWORD RULES -->
<ul class="list-unstyled small">
<li id="len" class="text-danger">❌ At least 8 characters</li>
<li id="upper" class="text-danger">❌ One uppercase letter</li>
<li id="lower" class="text-danger">❌ One lowercase letter</li>
<li id="num" class="text-danger">❌ One number</li>
<li id="spec" class="text-danger">❌ One special character</li>
</ul>

<button id="btnRegister"
        name="register"
        class="btn btn-primary w-100"
        disabled>
Register
</button>

<p class="text-center mt-2">
<a href="login.php">Already have an account?</a>
</p>

</form>

</div>
</div>
</div>

<script>
function togglePass(){
  let p = document.getElementById("password");
  p.type = (p.type === "password") ? "text" : "password";
}

function checkPassword(){
  let p = document.getElementById("password").value;

  let rules = {
    len: p.length >= 8,
    upper: /[A-Z]/.test(p),
    lower: /[a-z]/.test(p),
    num: /\d/.test(p),
    spec: /[^A-Za-z0-9]/.test(p)
  };

  let ok = true;

  for(let r in rules){
    let el = document.getElementById(r);
    if(rules[r]){
      el.className = "text-success";
      el.innerHTML = "✅ " + el.innerText.replace("❌ ","");
    }else{
      el.className = "text-danger";
      el.innerHTML = "❌ " + el.innerText.replace("✅ ","");
      ok = false;
    }
  }

  document.getElementById("btnRegister").disabled = !ok;
}
</script>

</body>
</html>
