<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - ShopNest</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
  <!-- Style personnalisé (UIverse + ShopNest) -->
  <link rel="stylesheet" href="../static/css/register.css">

  <style>
    /* Couleur orangered adaptée */
    :root {
      --main-color: orangered;
    }

    body {
      background: #f9f9f9;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
    }
    .form {
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-width: 350px;
    width: 450px;
    padding: 20px;
    border-radius: 20px;
    position: relative;
    background-color: #1a1a1a;
    color: #fff;
    border: 1px solid #333;
  }
  
  .title {
    font-size: 28px;
    font-weight: 600;
    letter-spacing: -1px;
    position: relative;
    display: flex;
    align-items: center;
    padding-left: 30px;
    color: #FF4500;
  }
  
  .title::before {
    width: 18px;
    height: 18px;
  }
  
  .title::after {
    width: 18px;
    height: 18px;
    animation: pulse 1s linear infinite;
  }
  
  .title::before,
  .title::after {
    position: absolute;
    content: "";
    height: 16px;
    width: 16px;
    border-radius: 50%;
    left: 0px;
    background-color: #FF4500;
  }
  
  .message, 
  .signin {
    font-size: 14.5px;
    color: rgba(255, 255, 255, 0.7);
  }
  
  .signin {
    text-align: center;
  }
  
  .signin a:hover {
    text-decoration: underline rgb(225, 156, 65);
  }
  
  .signin a {
    color: #FF4500;
  }
  
  .flex {
    display: flex;
    width: 100%;
    gap: 6px;
  }
  
  .form label {
    position: relative;
  }
  
  .form label .input {
    background-color: #333;
    color: #fff;
    width: 100%;
    padding: 20px 05px 05px 10px;
    outline: 0;
    border: 1px solid rgba(105, 105, 105, 0.397);
    border-radius: 10px;
  }
  
  .form label .input + span {
    color: rgba(255, 255, 255, 0.5);
    position: absolute;
    left: 10px;
    top: 0px;
    font-size: 0.9em;
    cursor: text;
    transition: 0.3s ease;
  }
  
  .form label .input:placeholder-shown + span {
    top: 12.5px;
    font-size: 0.9em;
  }
  
  .form label .input:focus + span,
  .form label .input:valid + span {
    color: #FF4500;
    top: 0px;
    font-size: 0.7em;
    font-weight: 600;
  }
  
  .input {
    font-size: medium;
  }
  
  .submit {
    border: none;
    outline: none;
    padding: 10px;
    border-radius: 10px;
    color: #fff;
    font-size: 16px;
    transform: .3s ease;
    background-color: #FF4500;
  }
  
  .submit:hover {
    background-color: #FF450096;
  }
  
  @keyframes pulse {
    from {
      transform: scale(0.9);
      opacity: 1;
    }
  
    to {
      transform: scale(1.8);
      opacity: 0;
    }
  }

    #response {
        border-radius: 8px;
        padding: 15px;
        font-size: 14px;
        position: fixed;
        right: 30px;
        bottom: 30px;
        width: max-content;
    }
    
.back_home{
    padding: 10px 25px;
    border: 2px solid #FF4500;
    border-radius: 10px;
    border: 1px solid #FF4500;
    background-color: #1a1a1a;
    text-decoration: none;
    text-align: center;
    color: #FF4500;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.back_home:hover {
    background-color: #FF4500;
    color: #fff;
}
  </style>
</head>
<body>

  <form class="form" id="registerForm" action="register_api.php" method="POST">
    <p class="title">Register</p>
    <p class="message">Signup now and get full access to ShopNest.</p>

    <label>
      <input class="input" type="text" name="username" required>
      <span>Username</span>
    </label>

    <label>
      <input class="input" type="email" name="email" required>
      <span>Email</span>
    </label> 

    <label>
      <input class="input" type="text" name="city">
      <span>City</span>
    </label>

    <label>
      <input class="input" type="password" name="password" required>
      <span>Password</span>
    </label>

    <label>
      <input class="input" type="password" name="confirm_password" required>
      <span>Confirm Password</span>
    </label>

    <button class="submit" type="submit">Register</button>
    
    <a href="index.php" class="back_home">Back</a>
    <p class="signin">Already have an account? <a href="login.php">Signin</a></p>
  </form>

  <div id="response"></div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- JS Fetch API -->
  <script>
    document.getElementById('registerForm').addEventListener('submit', async function (e) {
      e.preventDefault();
      const formData = new FormData(this);

      const response = await fetch('../api/register_api.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.json();
      document.getElementById('response').innerText = result.message;
    });
  </script>

</body>
</html>
