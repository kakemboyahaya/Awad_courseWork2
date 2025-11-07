<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Login - Hospital Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --success: #059669;
            --danger: #dc2626;
            --light: #f8fafc;
            --dark: #1e293b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--success), #047857);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: var(--dark);
        }

        .login-container {
            background: white;
            padding: 2.5rem;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            width: 100%;
            max-width: 450px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header h1 {
            font-size: 1.875rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--success);
            box-shadow: 0 0 0 3px rgba(5,150,105,0.1);
        }

        .password-section {
            display: none;
        }

        .password-section.show {
            display: block;
        }

        .login-button {
            width: 100%;
            padding: 0.875rem;
            background: var(--success);
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .login-button:hover {
            background: #047857;
        }

        .error-message {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: var(--danger);
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .success-message {
            background: #ecfdf5;
            border: 1px solid #d1fae5;
            color: var(--success);
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        @media (max-width: 640px) {
            .login-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Doctor Login</h1>
            <p>Please enter your credentials to continue</p>
        </div>

        @if($errors->any())
            <div class="error-message">
                <ul style="list-style: none; padding: 0; margin: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('status'))
            <div class="success-message">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/doctor/login') }}" id="doctorLoginForm">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                    placeholder="Enter your email"
                >
            </div>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required
                    placeholder="Enter your full name"
                >
            </div>

            <div class="form-group password-section" id="passwordSection">
                <label for="password">Set Your Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Create a strong password"
                >
            </div>

            <div class="form-group password-section" id="passwordConfirmSection">
                <label for="password_confirmation">Confirm Password</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    placeholder="Confirm your password"
                >
            </div>

            <button type="submit" class="login-button" id="submitButton">
                Verify Credentials
            </button>
        </form>
    </div>

    <script>
        let isVerified = false;
        const form = document.getElementById('doctorLoginForm');
        const emailInput = document.getElementById('email');
        const nameInput = document.getElementById('name');
        const passwordSection = document.getElementById('passwordSection');
        const passwordConfirmSection = document.getElementById('passwordConfirmSection');
        const submitButton = document.getElementById('submitButton');
        const csrfToken = document.querySelector('input[name="_token"]').value;

        submitButton.addEventListener('click', async function(e) {
            e.preventDefault();

            // Validate required fields
            if (!emailInput.value || !nameInput.value) {
                alert('Please fill in all required fields');
                return;
            }
            
            if (!isVerified) {
                const formData = new FormData();
                formData.append('email', emailInput.value.trim());
                formData.append('name', nameInput.value.trim());
                formData.append('_token', csrfToken);

                try {
                    const response = await fetch('/doctor/verify', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();
                    
                    if (data.verified) {
                        passwordSection.classList.add('show');
                        passwordConfirmSection.classList.add('show');
                        submitButton.textContent = 'Set Password & Login';
                        isVerified = true;
                        
                        // Enable password fields and make them required
                        document.getElementById('password').required = true;
                        document.getElementById('password_confirmation').required = true;
                    } else {
                        alert('Invalid credentials. Please check your email and name.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                }
            } else {
                // If already verified, validate password and submit
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('password_confirmation').value;

                if (!password || password.length < 8) {
                    alert('Password must be at least 8 characters long');
                    return;
                }

                if (password !== confirmPassword) {
                    alert('Passwords do not match!');
                    return;
                }

                form.submit();
            }
        });
    </script>
</body>
</html>
