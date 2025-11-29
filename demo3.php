<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Log In / Sign Up</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v2.1.9/css/unicons.css">
  <link rel="stylesheet" href="demo2.css">
</head>
<body>
    <div class="section">
  <div class="container">
    <div class="row full-height justify-content-center">
      <div class="col-12 text-center align-self-center py-5">
        <div class="section pb-5 pt-5 pt-sm-2 text-center">
          <input class="checkbox" type="checkbox" id="reg-log" name="reg-log"/>
          <label for="reg-log"></label>
          <div class="card-3d-wrap mx-auto">
            <div class="card-3d-wrapper">
              <!-- Login Form -->
              <div class="card-front">
<div class="center-wrap">
                  <div class="section text-center">
                    <h4 class="mb-4 pb-3">Log In</h4>
                    <form  id="loginForm" action="login.php" method="POST">
                      <div class="form-group">
                        <input type="email" name="logemail" class="form-style" placeholder="Your Email" required>
                        <i class="input-icon uil uil-at"></i>
                      </div>  
                      <div class="form-group mt-2">
                        <input type="password" name="logpass" class="form-style" placeholder="Your Password" required>
                        <i class="input-icon uil uil-lock-alt"></i>
                      </div>
                      <button type="submit" class="btn mt-4">Login</button>
                    </form>
                    <p class="mb-0 mt-4 text-center"><a href="#" class="link">Forgot your password?</a></p>
                  </div>
                </div>
              </div>

              <!-- Sign Up Form -->
              <div class="card-back">
                <div class="center-wrap">
   <div class="section text-center">
                    <h4 class="mb-4 pb-3">Sign Up</h4>
                    <form  id="signupForm" action="signup.php" method="POST">
                      <div class="form-group">
                        <input type="text" name="logname" class="form-style" placeholder="Your Full Name" required>
                        <i class="input-icon uil uil-user"></i>
                      </div>  
                      <div class="form-group mt-2">
                        <input type="email" name="logemail" class="form-style" placeholder="Your Email" required>
                        <i class="input-icon uil uil-at"></i>
                      </div>  
                      <div class="form-group mt-2">
                        <input type="password" name="logpass" class="form-style" placeholder="Your Password" required>
                        <i class="input-icon uil uil-lock-alt"></i>
                      </div>
                      <button type="submit" class="btn mt-4">Sign Up</button>
                    </form>
                  </div>
  </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="./script.js"></script>
<script>
  function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
  }

  document.getElementById("loginForm").addEventListener("submit", function(e) {
    const email = this.logemail.value.trim();
    const password = this.logpass.value;

    if (!isValidEmail(email)) {
      alert("Please enter a valid email.");
      e.preventDefault();
    } else if (password.length < 6) {
      alert("Password must be at least 6 characters.");
      e.preventDefault();
    }
  });

  document.getElementById("signupForm").addEventListener("submit", function(e) {
    const name = this.logname.value.trim();
    const email = this.logemail.value.trim();
    const password = this.logpass.value;

    if (name === "") {
      alert("Please enter your name.");
      e.preventDefault();
    } else if (!isValidEmail(email)) {
      alert("Please enter a valid email.");
      e.preventDefault();
    } else if (password.length < 6) {
      alert("Password must be at least 6 characters.");
      e.preventDefault();
    }
  });
</script>

</body>
</html>
</body>