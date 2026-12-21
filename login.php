<?php 

include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $sql = $conn->prepare("select id,name,password from user where email=?");
    $sql->bind_param("s",$email);
    $sql->execute();
    $sql->bind_result($id,$name,$password);
    $sql->fetch();

    if (password_verify($pass,$password)) {
        $_SESSION['id'] = $id;
        $_SESSION['name'] = $name;
        header("Location:dashboard.php");
    } else {
        echo "<script>alert('Login Failed...');</script>";
    }
    

}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Login Page</title>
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
        </header>
        <main>
            <h3 class="text-center mt-4">Login With Us...</h3>
            <p class="text-center mb-4 text-muted fs-6">Login your account to join us</p>

            <div
                class="container col-5 my-4 p-4 rounded border shadow"
            >
                <form method="POST">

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

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Login
                    </button>

                    <p class="text-center" text-muted>Don't have account?<a href="register.php" class="login-link">Register</a></p>
                    
                    
                </form>
            </div>
            
        </main>
        <footer>
        </footer>
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
