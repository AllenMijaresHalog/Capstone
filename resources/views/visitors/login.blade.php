<!-- resources/views/visitors/login.blade.php -->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>Login Page</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />

        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    </head>
    <body class="bg-light d-flex justify-content-center align-items-center vh-md-100">
        <div class="container bg-white shadow-lg p-0 my-5" style="max-width: 900px;">
            <div class="row g-0 flex-column flex-md-row">
                <div class="col-md-6 order-md-2 p-5 bg-success text-white d-flex flex-column justify-content-center align-items-center">
                    <h3 class="mb-5 fw-bold text-center font-header">Roman Catholic Cemetery Website</h3>
                    <h4 class="font-header mb-3">New Here?</h4>
                    <p class="text-center mb-4 font-body">Sign up now to unlock and explore exclusive features available only to registered users!</p>
                    <a href="{{ route('create') }}" style="border-radius: 20px;" class="btn w-75 btn-light font-header">Sign Up</a>
                    <a href="{{ route('home') }}" class="btn mt-4 font-header text-white"><u>Browse & Stay Logged out</u></a>
                </div>

                <div class="col-md-6 order-md-1 p-5 d-flex flex-column justify-content-center bg-light">
                    <h2 class="mb-4 fw-bold text-center font-header">Login to Your Account</h2>
                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}">
                        @csrf 
                        <!-- Error handling -->
                        @if ($errors->has('login'))
                        <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
                            <p class="font-header m-0" style="text-align: justify;">{{ $errors->first('login') }}</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif
                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label font-header">Email</label>
                            <input type="email" class="form-control font-body" id="email" placeholder="Enter your email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" />
                        </div>
                        <!-- Password -->
                        <div class="mb-1">
                            <label for="password" class="form-label font-header">Password</label>
                            <input type="password" class="form-control font-body" id="password" placeholder="Enter your password" name="password" required autocomplete="password" />
                        </div>
                        <!-- Show Password Checkbox -->
                        <div class="form-check mb-3 mt-3">
                            <input class="form-check-input" type="checkbox" id="showPasswordCheck" />
                            <label class="form-check-label" for="showPasswordCheck" class="font-header">Show Password</label>
                        </div>
                        <!-- Forgot Password Link -->
                        <div class="d-flex justify-content-between mb-3">
                            <div></div>
                            <a href="landing/forgot-password" id="forgotPasswordBtn" class="text-decoration-none text-dark font-header">Forgot Password?</a>
                        </div>
                        <!-- Login Button -->
                        <button type="submit" class="btn btn-primary w-100 fs-6 font-header">Login</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Forgot Password Modal -->
        <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title w-100 text-center" id="forgotPasswordModalLabel">Forgot Password</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                      <!-- Step Indicator -->
                      <div class="d-flex justify-content-center align-items-center mb-4">
                          <div class="step-circle active">1</div>
                          <div class="step-line"></div>
                          <div class="step-circle">2</div>
                      </div>

                      <!-- Reset Password Text -->
                      <h5 class="mt-4">Reset your password</h5>
                      <p>We will send a verification code to the email associated with your account. Please check your email to receive the code and reset your password.</p>

                      <!-- Enter Code Input -->
                      <div class="input-group mb-3">
                          <input id="verificationCode" type="text" class="form-control" placeholder="Enter code here" aria-label="Enter code" />
                          <button id="resendVerificationCode"   class="btn btn-outline-secondary" type="button">Resend Code</button>
                          <span class="input-group-text">
                              <!-- Tooltip for info icon -->
                              <i
                                  class="fa-solid fa-info-circle"
                                  data-bs-toggle="tooltip"
                                  data-bs-placement="bottom"
                                  title="The verification code will expire after 10 minutes. If you do not receive the code within this time, please click 'Send Code' again."
                              ></i>
                          </span>
                      </div>

                      <!-- Back to Login and Verify Buttons -->
                      <div class="d-flex justify-content-between align-items-center">
                          <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal"> <i class="fa-solid fa-chevron-left"></i> Back to Login </a>
                          <!-- Open New Password Modal when Verify button is clicked -->
                          <button id="verifyCode" class="btn btn-primary">Verify</button>
                      </div>
                  </div>
              </div>
          </div>
      </div>

      <!-- New Password Modal -->
      <div class="modal fade" id="newPasswordModal" tabindex="-1" aria-labelledby="newPasswordModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title w-100 text-center" id="newPasswordModalLabel">Forgot Password</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                      <!-- Step Indicator -->
                      <div class="d-flex justify-content-center align-items-center mb-4">
                          <div class="step-circle active">1</div>
                          <div class="step-line active"></div>
                          <div class="step-circle active">2</div>
                      </div>

                      <!-- Enter New Password Form -->
                      <h5>Enter New Password</h5>
                      <form>
                          <div class="mb-3">
                              <label for="newPassword" class="form-label">New Password</label>
                              <input type="password" class="form-control" id="newPassword" placeholder="Enter new password" />
                          </div>
                          <div class="mb-3">
                              <label for="confirmPassword" class="form-label">Confirm Password</label>
                              <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm new password" />
                          </div>
                          <button id="updatePassword" type="button" class="btn btn-primary w-100">Save Changes</button>
                      </form>
                  </div>
                  <div class="modal-footer">
                      <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal"> <i class="fa-solid fa-chevron-left"></i> Back to Login </a>
                  </div>
              </div>
          </div>
      </div>

      <!-- Success Modal -->
      <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title w-100 text-center" id="successModalLabel"><i class="fa-solid fa-circle-check"></i> Success</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body text-center">
                      <p>Your password has been successfully changed!</p>
                      <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Okay</button>
                  </div>
              </div>
          </div>
      </div>

     <!-- Bootstrap JS and Icons -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script>
  document.getElementById("showPasswordCheck").addEventListener("change", function () {
      const passwordInput = document.getElementById("password");
      if (this.checked) {
          passwordInput.setAttribute("type", "text"); // Show password
      } else {
          passwordInput.setAttribute("type", "password"); // Hide password
      }
  });


//check email exist and validate, then call backend to send code to given email
document.addEventListener('DOMContentLoaded', function() {
  
  document.getElementById('forgotPasswordBtn').addEventListener('click', function(e) {
      e.preventDefault(); // Prevent the default action
      
      // Get the email input element
      var emailInput = document.getElementById('email').value;
      
      // Check if email is inputted
      if (!emailInput) {
          alert('Please enter your email address before proceeding.');
          return; // Stop execution if no email is provided
      }
      
      // Here you can perform email validation (optional)
      if (!validateEmail(emailInput)) {
          alert('Please enter a valid email address.');
          return;
      }
      
      // Simulate sending verification code (replace with actual email sending function)
      sendVerificationCode(emailInput)
      
  });
  
  const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
  function sendVerificationCode(email) {
      const data = {
          email: email
        };
      
        fetch('/password/send-verification', {
          method: 'POST', // HTTP method
          headers: {
            'Content-Type': 'application/json', // Tell the server we are sending JSON
            'X-CSRF-TOKEN': csrfToken // Pass the CSRF token for Laravel
          },
          body: JSON.stringify(data)
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Error sending verification code');
          }
          return response.json();
        })
        .then(data => {
          if (data.success) {
              var forgotPasswordModal = new bootstrap.Modal(document.getElementById('forgotPasswordModal'), {
                  keyboard: false
              });
              forgotPasswordModal.show();
          } else {
              alert('Failed to send verification code: ' + data.message);
              location.reload();
          }
        })
        .catch(error => {
          alert('There was an error sending the verification code.');
          location.reload();
        });
  }

  document.getElementById('resendVerificationCode').addEventListener('click', function(e) {
    e.preventDefault(); // Prevent the default action
    var email = document.getElementById('email').value;
      
    const data = {
          email: email
        };
        fetch('/password/send-verification', {
          method: 'POST', // HTTP method
          headers: {
            'Content-Type': 'application/json', // Tell the server we are sending JSON
            'X-CSRF-TOKEN': csrfToken // Pass the CSRF token for Laravel
          },
          body: JSON.stringify(data)
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Error resending verification code');
          }
          return response.json();
        })
        .then(data => {
          if (data.success) {
              alert('Success resending verification code: ' + data.message);
          } else {
              alert('Failed to resend verification code: ' + data.message);
          }
        })
        .catch(error => {
          alert('There was an error resending the verification code.');
        });
  });
  
  // Simple email validation function
  function validateEmail(email) {
      var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      return re.test(email);
  }
  
  document.getElementById('verifyCode').addEventListener('click', function(e) {
      e.preventDefault(); // Prevent the default action
      var verificationCode = document.getElementById('verificationCode').value;
      var emailInput = document.getElementById('email').value;
      const data = {
          email: emailInput,
          verificationCode: verificationCode,
        };
      
      fetch('/password/validate-code', {
          method: 'POST', // HTTP method
          headers: {
            'Content-Type': 'application/json', // Tell the server we are sending JSON
            'X-CSRF-TOKEN': csrfToken // Pass the CSRF token for Laravel
          },
          body: JSON.stringify(data)
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Error sending verification code');
          }
          return response.json(); 
        })
        .then(data => {
          if (data.success) {
            //get and check if password modal is open
            var forgotPasswordModal = (document.getElementById('forgotPasswordModal'));
              if(forgotPasswordModal){
                  forgotPasswordModal.classList.remove("show");
                  document.querySelector('.modal-backdrop').remove();
              }
              
              var newPasswordModal = new bootstrap.Modal(document.getElementById('newPasswordModal'), {
              });
              
              newPasswordModal.show();

          } else {
            alert('Failed to validate verification code: ' + data.message);
            return false;
          }
        })
        .catch(error => {
          alert('There was an error validating the verification code.');
        });
  })
  
  document.getElementById('updatePassword').addEventListener('click', function(e) {
      e.preventDefault(); // Prevent the default action
      var newPassword = document.getElementById('confirmPassword').value;
      var emailInput = document.getElementById('email').value;
      const data = {
          email: emailInput,
          newPassword: newPassword,
        };
      
      console.log(emailInput);
      console.log(newPassword);
      fetch('/password/update-password', {
          method: 'POST', // HTTP method
          headers: {
            'Content-Type': 'application/json', // Tell the server we are sending JSON
            'X-CSRF-TOKEN': csrfToken // Pass the CSRF token for Laravel
          },
          body: JSON.stringify(data) // Convert the data object to a JSON string
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Error sending verification code');
          }
          return response.json(); // Parse JSON response
        })
        .then(data => {
          if (data.success) {
            
            var newPasswordModal = (document.getElementById('newPasswordModal'));
              if(newPasswordModal){
                  newPasswordModal.classList.remove("show");
                  document.querySelector('.modal-backdrop').remove();
              }
              
              var newPasswordModal = new bootstrap.Modal(document.getElementById('newPasswordModal'), {
              });
              newPasswordModal.hide();
              
              var successModal = new bootstrap.Modal(document.getElementById('successModal'), {
                  keyboard: false // Prevents closing when pressing 'Esc' key
              });
              successModal.show();
              setTimeout(location.reload(), 5000);

          } else {
            alert('Failed to send verification code: ' + data.message);
          }
        })
        .catch(error => {
          alert('There was an error validating the verification code.');
        });
  })
});
</script>

        @if(session('message'))
        <script>
            alert("{{ session('message') }}");
        </script>
        @endif
    </body>
</html>