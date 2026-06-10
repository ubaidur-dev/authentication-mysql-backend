<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareerPath - Sign Up</title>
    <link rel="stylesheet" href="/css/auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="page-wrapper">
        
        <div class="blank-side order-1">
            <img src="/images/auth-bg-1.png" alt="Auth Background" style="width: 100%; height: 100%; object-fit: cover; display: block;">
        </div>
        
        <div class="form-side order-2">
            <div class="main-box">
                
                <div class="heading-area">
                    <h1>Create Your Account</h1>
                    <p>Start your journey to your dream career</p>
                </div>

                @if($errors->any())
                    <div style="background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; font-family: 'Poppins', sans-serif; font-weight: 500;">
                        <ul style="margin: 0; padding-left: 15px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('error'))
                    <div style="background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; font-family: 'Poppins', sans-serif; font-weight: 500;">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ url('/signup') }}" method="POST">
                    @csrf
                    
                    <div class="toggle-bar">
                        <input type="hidden" name="role" id="userRole" value="student">
                        <button type="button" id="studentTab" onclick="selectRole('student')" class="toggle-btn active-student">Student</button>
                        <button type="button" id="adminTab" onclick="selectRole('admin')" class="toggle-btn inactive-admin">Admin</button>
                    </div>

                    <div class="input-div">
                        <label>Full Name</label>
                        <div class="field-wrapper">
                            <input type="text" id="fullName" name="name" value="{{ old('name') }}" placeholder="Enter Full Name" required 
                                   pattern=".*\s+.*" title="Please enter more than one word for your full name." class="my-input" oninput="validateFullName(this)">
                        </div>
                    </div>

                    <div class="input-div">
                        <label>Email</label>
                        <div class="field-wrapper">
                            <input type="email" id="emailField" name="email" value="{{ old('email') }}" placeholder="Enter email address" required class="my-input" oninput="validateEmail(this)">
                        </div>
                    </div>

                    <div class="input-div" style="margin-bottom: 8px;">
                        <div class="strength-header">
                            <label style="margin-bottom: 0;">Password</label>
                            
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div id="indicatorGroup" class="strength-indicators-group">
                                    <span id="strengthText" class="strength-text" style="color: #ef4444;">Weak</span>
                                </div>

                                <button type="button" class="info-btn">i
                                    <div class="info-popup">
                                        <strong>Password Rules Details:</strong>
                                        <ul style="color: #374151; font-weight: 500;">
                                            <li><span style="color: #b91c1c; font-weight: bold;">Weak:</span> Less than 8 characters.</li>
                                            <li><span style="color: #b45309; font-weight: bold;">Medium:</span> 8+ characters only.</li>
                                            <li><span style="color: #059669; font-weight: bold;">Fair:</span> 8+ chars with either @ or Capital letter.</li>
                                            <li><span style="color: #047857; font-weight: bold;">Excellent:</span> 8+ chars + @ + Capital letter.</li>
                                        </ul>
                                    </div>
                                </button>
                            </div>
                        </div>

                        <div class="field-wrapper">
                            <input type="password" id="regPass" name="password" placeholder="Enter Password" required minlength="8" 
                                   class="my-input" onfocus="showPasswordTracker()" onblur="hidePasswordTracker()" oninput="checkPasswordStrength(this)">
                            <button type="button" onclick="togglePasswordVisibility('regPass')" class="eye-icon-btn">👁</button>
                        </div>

                        <div class="meter-container" id="meterBlockWrapper">
                            <div class="meter-box" id="box1"></div>
                            <div class="meter-box" id="box2"></div>
                            <div class="meter-box" id="box3"></div>
                            <div class="meter-box" id="box4"></div>
                        </div>
                    </div>

                    <div class="input-div">
                        <label>Confirm Password</label>
                        <div class="field-wrapper">
                            <input type="password" id="confirmPass" name="password_confirmation" placeholder="Enter Confirm Password" required 
                                   class="my-input" oninput="matchPasswords()">
                            <button type="button" onclick="togglePasswordVisibility('confirmPass')" class="eye-icon-btn">👁</button>
                        </div>
                    </div>

                    <div class="terms-row">
                        <input type="checkbox" required style="margin-top: 3px;">
                        <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.</span>
                    </div>

                    <button type="submit" class="pink-btn">Create Account</button>
                </form>

                <div class="or-line">or continue with</div>

                <button type="button" class="google-btn">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" style="width: 18px; height: 18px;">
                    <span>Sign up with Google</span>
                </button>

                <p class="footer-text">
                    Already have an account? <a href="{{ route('login') }}">Login</a>
                </p>

            </div>
        </div>

    </div>

    <script>
        function validateFullName(inputElement) {
            var totalWords = inputElement.value.trim().split(/\s+/).filter(word => word.length > 0);
            
            if (totalWords.length > 1) {
                inputElement.className = "my-input valid-marker";
            } else {
                inputElement.className = "my-input invalid-marker";
            }
        }

        function validateEmail(inputElement) {
            if (inputElement.value.includes('@')) {
                inputElement.className = "my-input valid-marker";
            } else {
                inputElement.className = "my-input invalid-marker";
            }
        }

        function showPasswordTracker() {
            document.getElementById('indicatorGroup').style.display = 'inline-flex';
            document.getElementById('meterBlockWrapper').style.display = 'flex';
        }

        function hidePasswordTracker() {
            document.getElementById('indicatorGroup').style.display = 'none';
            document.getElementById('meterBlockWrapper').style.display = 'none';
        }

        function checkPasswordStrength(inputElement) {
            var passwordText = inputElement.value;
            
            var hasAtSymbol = passwordText.includes('@');
            var hasCapitalLetter = /[A-Z]/.test(passwordText);
            var isLengthGreaterThen8 = passwordText.length >= 8;

            var firstBox = document.getElementById('box1');
            var secondBox = document.getElementById('box2');
            var thirdBox = document.getElementById('box3');
            var fourthBox = document.getElementById('box4');
            var labelText = document.getElementById('strengthText');

            firstBox.style.backgroundColor = '#e5e7eb';
            secondBox.style.backgroundColor = '#e5e7eb';
            thirdBox.style.backgroundColor = '#e5e7eb';
            fourthBox.style.backgroundColor = '#e5e7eb';

            matchPasswords();

            if (passwordText.length === 0) {
                inputElement.className = "my-input";
                labelText.textContent = "Weak";
                labelText.style.color = "#ef4444";
                return;
            }

            if (isLengthGreaterThen8 == false) {
                inputElement.className = "my-input invalid-marker";
                labelText.textContent = "Weak";
                labelText.style.color = "#ef4444";
                firstBox.style.backgroundColor = "#ef4444";
            } 

            else if (isLengthGreaterThen8 == true && hasAtSymbol == false && hasCapitalLetter == false) {
                inputElement.className = "my-input invalid-marker";
                labelText.textContent = "Medium";
                labelText.style.color = "#d97706";
                firstBox.style.backgroundColor = "#d97706";
                secondBox.style.backgroundColor = "#d97706";
            } 

            else if (isLengthGreaterThen8 == true && (hasAtSymbol == true || hasCapitalLetter == true) && !(hasAtSymbol == true && hasCapitalLetter == true)) {
                inputElement.className = "my-input valid-marker";
                labelText.textContent = "Fair";
                labelText.style.color = "#34d399";
                firstBox.style.backgroundColor = "#34d399";
                secondBox.style.backgroundColor = "#34d399";
                thirdBox.style.backgroundColor = "#34d399";
            }
            
            else if (isLengthGreaterThen8 == true && hasAtSymbol == true && hasCapitalLetter == true) {
                inputElement.className = "my-input valid-marker";
                labelText.textContent = "Excellent";
                labelText.style.color = "#059669";
                firstBox.style.backgroundColor = "#059669";
                secondBox.style.backgroundColor = "#059669";
                thirdBox.style.backgroundColor = "#059669";
                fourthBox.style.backgroundColor = "#059669";
            }
        }

        function matchPasswords() {
            var originalPasswordInput = document.getElementById('regPass');
            var confirmPasswordInput = document.getElementById('confirmPass');

            if (confirmPasswordInput.value.length === 0) {
                confirmPasswordInput.className = "my-input";
                confirmPasswordInput.setCustomValidity("");
                return;
            }

            if (originalPasswordInput.value === confirmPasswordInput.value) {
                confirmPasswordInput.className = "my-input valid-marker"; 
                confirmPasswordInput.setCustomValidity(""); 
            } else {
                confirmPasswordInput.className = "my-input invalid-marker"; 
                confirmPasswordInput.setCustomValidity("Passwords do not match!"); 
            }
        }

        function togglePasswordVisibility(fieldId) {
            var targetInput = document.getElementById(fieldId);
            if (targetInput.type === "password") {
                targetInput.type = "text";
            } else {
                targetInput.type = "password";
            }
        }

        function selectRole(roleName) {
            document.getElementById('userRole').value = roleName;
            var studentTab = document.getElementById('studentTab');
            var adminTab = document.getElementById('adminTab');

            if (roleName === 'student') {
                studentTab.className = "toggle-btn active-student";
                adminTab.className = "toggle-btn inactive-admin";
                adminTab.style.color = "#bd24df"; 
            } else {
                studentTab.className = "toggle-btn";
                studentTab.style.color = "#6b7280";
                adminTab.className = "toggle-btn active-admin";
            }
        }
    </script>
</body>
</html>