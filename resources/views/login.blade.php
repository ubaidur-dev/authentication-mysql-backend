<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to CareerPath - Log In</title>
    <link rel="stylesheet" href="/css/auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="page-wrapper">
        
        <div class="form-side order-1">
            <div class="main-box">
                
                <div class="heading-area">
                    <h1>Welcome Back</h1>
                    <p>Sign in to continue your career journey</p>
                </div>

                @if(session('success'))
                    <div style="background-color: #d1fae5; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; font-family: 'Poppins', sans-serif; font-weight: 500;">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div style="background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; font-family: 'Poppins', sans-serif; font-weight: 500;">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ url('/login') }}" method="POST">
                @csrf
                    
                    <div class="toggle-bar">
                        <input type="hidden" name="role" id="userRole" value="student">
                        <button type="button" id="studentTab" onclick="selectRole('student')" class="toggle-btn active-student">Student</button>
                        <button type="button" id="adminTab" onclick="selectRole('admin')" class="toggle-btn inactive-admin">Admin</button>
                    </div>

                    <div class="input-div">
                        <label>Email</label>
                        <div class="field-wrapper">
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter email address" required class="my-input">
                        </div>
                    </div>

                    <div class="input-div">
                        <label>Password</label>
                        <div class="field-wrapper">
                            <input type="password" id="passInput" name="password" placeholder="Enter Password" required class="my-input">
                            <button type="button" onclick="togglePasswordVisibility()" class="eye-icon-btn">👁</button>
                        </div>
                    </div>

                    <div class="extra-options">
                        <label class="check-row">
                            <input type="checkbox" name="remember"> Remember Me
                        </label>
                        <a href="{{ route('forgot') }}" class="forgot-link" style="text-decoration: none; font-family: 'Poppins', sans-serif;">Forgot Password?</a>
                    </div>

                    <button type="submit" class="pink-btn">Sign In</button>
                </form>

                <div class="or-line">or continue with</div>

                <button type="button" class="google-btn">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" style="width: 18px; height: 18px;">
                    <span>Sign in with Google</span>
                </button>

                <p class="footer-text">
                    Don't have an account? <a href="{{ route('signup') }}">Sign Up</a>
                </p>

            </div>
        </div>

        <div class="blank-side order-2">
            <img src="/images/auth-bg-2.png" alt="Auth Background" style="width: 100%; height: 100%; object-fit: cover; display: block;">
        </div>

    </div>

    <script>
        function togglePasswordVisibility() {
            var input = document.getElementById("passInput");
            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password";
            }
        }

        function selectRole(roleName) {
            document.getElementById('userRole').value = roleName;
            var studentTab = document.getElementById('studentTab');
            var adminTab = document.getElementById('adminTab');

            if (roleName === 'student') {
                studentTab.className = "toggle-btn active-student";
                adminTab.className = "toggle-btn inactive-admin";
            } else {
                studentTab.className = "toggle-btn";
                studentTab.style.color = "#6b7280";
                adminTab.className = "toggle-btn active-admin";
            }
        }
    </script>
</body>
</html>