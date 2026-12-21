<?php 
include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile=$_POST['mobile'];
    $dob=$_POST['dob'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];

    if ($pass !== $cpass) {
        echo "<script>alert('Password not Match');</script>";
    } else {
        $check = $conn->prepare("select email from user where email=?");
        $check->bind_param("s",$email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('Email already exists');</script>";
        } else {
            $pass = password_hash($pass,PASSWORD_BCRYPT);
            $sql = $conn->prepare("insert into user(name,email,mobile,dob,address,city,password) values(?,?,?,?,?,?,?)");
            $sql->bind_param("ssiisss",$name,$email,$mobile,$dob,$address,$city,$pass);

            if ($sql->execute()) {
                header("Location:login.php");
            } else {
                echo "<script>alert('Registration Failed...');</script>";
            }
            
        }
        
    }
    

}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Register Page</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h3 class="text-center mt-4">Register With Us...</h3>
            <p class="text-center mb-4 text-muted fs-6">Create your account to join us</p>

            <div
                class="container col-5 my-4 p-4 rounded border shadow"
            >
                <form method="POST">

                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Enter your full name"
                            Required
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Enter your email"
                            Required
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label"> Phone Number</label>
                        <input
                            type="text"
                            class="form-control"
                            name="mobile"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Enter your phone number"
                            Required
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Date of Birth</label>
                        <input
                            type="date"
                            class="form-control"
                            name="dob"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Enter your DOB"
                            Required
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Address</label>
                        <input
                            type="text"
                            class="form-control"
                            name="address"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                       
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <input
                            type="text"
                            class="form-control"
                            name="city"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Enter your city"
                        />
                       
                    </div>
                    
                    

                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            name="pass"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Create your password"
                            Required
                        />
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Confirm Password</label>
                        <input
                            type="password"
                            class="form-control"
                            name="cpass"
                            id=""
                            aria-describedby="helpId"
                            placeholder="Confirm your password"
                            Required
                        />
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Create Account
                    </button>

                    <p class="text-center" text-muted>Already have account?
                        <a href="login.php" class="login-link">Login</a></p>
                    
                    
                </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
