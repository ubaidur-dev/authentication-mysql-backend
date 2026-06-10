<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareerPath - Forgot Password</title>
    <link rel="stylesheet" href="/css/auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="page-wrapper">
        
        <div class="form-side order-1">
            <div class="main-box" style="margin-top: -60px;">
                
                <div class="heading-area">
                    <h1>Forgot Password?</h1>
                    <p>Enter your email to recover your account password</p>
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

                <form action="{{ url('/forgot-password') }}" method="POST">
                    @csrf
                    
                    <div class="input-div">
                        <label>Email Address</label>
                        <div class="field-wrapper">
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter registered email address" required class="my-input">
                        </div>
                    </div>

                    <button type="submit" class="pink-btn" style="margin-top: 20px;">Send Password</button>
                </form>

                <p class="footer-text" style="margin-top: 30px;">
                    Remember your password? <a href="{{ route('login') }}">Back to Login</a>
                </p>

            </div>
        </div>

        <div class="blank-side order-2">
            <img src="/images/auth-bg-3.png" alt="Auth Background" style="width: 100%; height: 100%; object-fit: cover; display: block;">
        </div>

    </div>

</body>
</html>