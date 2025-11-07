<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor | Pulse Point Hospital</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e88e5;
            --primary-dark: #1565c0;
            --light: #f5f9ff;
            --dark: #333;
            --text: #444;
            --shadow: 0 4px 12px rgba(0,0,0,0.1);
            --danger: #dc3545;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Poppins', sans-serif; 
            background: var(--light); 
            color: var(--text);
            padding: 2rem;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: var(--shadow);
        }

        h1 {
            color: var(--dark);
            margin-bottom: 2rem;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark);
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            font-family: inherit;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
        }

        .invalid-feedback {
            color: var(--danger);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            border: none;
            margin-right: 1rem;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .actions {
            margin-top: 2rem;
        }

        .is-invalid {
            border-color: var(--danger);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Doctor</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li style="color: var(--danger)">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.doctor.update', $doctor->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name', $doctor->name) }}" required>
                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email', $doctor->email) }}" required>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="specialty">Specialty</label>
                <select class="form-control @error('specialty') is-invalid @enderror" 
                        id="specialty" name="specialty" required>
                    <option value="">Select Specialty</option>
                    <option value="Cardiology" {{ old('specialty', $doctor->specialty) == 'Cardiology' ? 'selected' : '' }}>Cardiology</option>
                    <option value="Neurology" {{ old('specialty', $doctor->specialty) == 'Neurology' ? 'selected' : '' }}>Neurology</option>
                    <option value="Orthopedics" {{ old('specialty', $doctor->specialty) == 'Orthopedics' ? 'selected' : '' }}>Orthopedics</option>
                    <option value="Pediatrics" {{ old('specialty', $doctor->specialty) == 'Pediatrics' ? 'selected' : '' }}>Pediatrics</option>
                </select>
                @error('specialty')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Update Doctor</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </form>
    </div>
</body>
</html>