 <?php
     $username = htmlspecialchars($_POST['username']);
     $email = htmlspecialchars($_POST['email']);
     $password = htmlspecialchars($_POST['password']);

     echo "<h2>Welcome, $username</h2>";
     echo "<p>Email: $email</p>";
     echo "<p>Password: $password</p>";
   ?>
