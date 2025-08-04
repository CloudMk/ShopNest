<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - ShopNest</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="../static/css/login.css">
</head>
<body>
    <form class="form" id="loginForm"  action="../api/login_api.php" method="POST">
        <p class="title">Login to ShopNest</p>
        <p class="message">Sign in to access your ShopNest account. </p>
        <label for="username_or_email">
            <input class="input" type="text" name="username_or_email" required>
            <span>Username or Email:</span>
        </label> 
            
        <label>
            <input class="input" type="password" required>
            <span>Password</span>
        </label>
        <label for="password">
            <input class="input"  type="password" name="password" required>
            <span>Confirm password</span>
        </label>
        <button class="submit">Login</button>
        <a href="index.php" class="back_home">Back</a>
        <p class="signin">Forgot your password ? <a href="#">Reset it</a> </p>
        <p class="signin">Don't have an account ? <a href="register.php">Sign up</a> </p>
    </form>
    <div id="response" class="mt-3"></div>

    <!-- Bootstrap 5.3.3 JS (déjà inclus dans ton code) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const responseDiv = document.getElementById('response');

            try {
                const response = await fetch('../api/login_api.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                // Créer une alerte Bootstrap selon le statut
                const alertType = result.status === 'success' ? 'success' : 'danger';
                responseDiv.innerHTML = `
                    <div class="alert alert-${alertType} alert-dismissible fade show" role="alert">
                        ${result.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;

                if (result.status === 'success') {
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 1000);
                }
            } catch (error) {
                // Alerte en cas d'erreur réseau
                responseDiv.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Server connection error. Please try again.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }
        });
    </script>
</body>
</html>
