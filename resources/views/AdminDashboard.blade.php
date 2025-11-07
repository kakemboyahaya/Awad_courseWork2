<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Pulse Point Hospital</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #1e88e5;
      --primary-dark: #1565c0;
      --primary-light: #64b5f6;
      --accent: #e53935;
      --light: #f5f9ff;
      --dark: #333;
      --text: #444;
      --shadow: 0 4px 12px rgba(0,0,0,0.1);
      --transition: all 0.3s ease;
    }

    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: 'Poppins', sans-serif; background: var(--light); color: var(--text); }
    h1,h2,h3,h4 { color: var(--dark); }

    /* Layout */
    .dashboard { display: flex; min-height: 100vh; }

    /* Booking Summary */
    .booking-summary {
      margin-bottom: 2rem;
      background: white;
      padding: 1.5rem;
      border-radius: 10px;
      box-shadow: var(--shadow);
    }

    .summary-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin-top: 1rem;
    }

    .summary-card {
      background: var(--light);
      padding: 1.5rem;
      border-radius: 8px;
      text-align: center;
      transition: var(--transition);
      cursor: pointer;
    }

    .summary-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow);
    }

    .summary-card.active {
      border: 2px solid var(--primary);
    }

    .summary-card h3 {
      font-size: 1.1rem;
      margin-bottom: 0.5rem;
    }

    .summary-card .count {
      font-size: 2rem;
      font-weight: 600;
      color: var(--primary);
      margin-bottom: 1rem;
    }

    .summary-card .card-link {
      color: var(--primary);
      text-decoration: none;
      font-weight: 500;
    }

    /* Appointments Table */
    .appointments-section {
      background: white;
      padding: 1.5rem;
      border-radius: 10px;
      box-shadow: var(--shadow);
      margin-bottom: 2rem;
      overflow-x: auto;
    }

    .appointments-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
    }

    .appointments-table th,
    .appointments-table td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    .appointments-table th {
      background: var(--primary-light);
      color: var(--dark);
      font-weight: 500;
    }

    .status-badge {
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 0.875rem;
      font-weight: 500;
    }

    .status-pending {
      background-color: #fef3c7;
      color: #92400e;
    }

    .status-approved {
      background-color: #d1fae5;
      color: #065f46;
    }

    .status-rejected {
      background-color: #fee2e2;
      color: #991b1b;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      background: var(--primary);
      color: white;
      display: flex;
      flex-direction: column;
      padding: 20px;
    }

    .sidebar h2 { font-size: 1.8rem; margin-bottom: 30px; color: white; }
    .sidebar a { color: white; text-decoration: none; padding: 12px 15px; border-radius: 8px; margin-bottom: 10px; display: block; transition: var(--transition);}
    .sidebar a:hover { background: var(--primary-dark); }

    /* Main content */
    .main-content { flex: 1; padding: 30px; background: var(--light); }
    .main-content h2 { margin-bottom: 20px; }

    /* Doctor Form */
    .doctor-form {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: var(--shadow);
      max-width: 600px;
      display: none; /* hidden initially */
    }

    .doctor-form label { display: block; margin-bottom: 5px; font-weight: 500; }
    .doctor-form input, .doctor-form select {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }
    .doctor-form button {
      background: var(--primary);
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 50px;
      cursor: pointer;
      font-size: 1rem;
      transition: var(--transition);
    }
    .doctor-form button:hover { background: var(--primary-dark); }

    /* Table */
    .doctor-table { margin-top: 40px; width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: var(--shadow); }
    .doctor-table th, .doctor-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
    .doctor-table th { background: var(--primary-light); color: var(--dark); }
    .doctor-table tr:hover { background: #f0f8ff; }

    @media(max-width:768px){
      .dashboard{flex-direction:column;}
      .sidebar{width:100%;flex-direction:row;overflow-x:auto;}
      .sidebar a{flex:1;text-align:center;}
      .main-content{padding:15px;}
    }

    .show-button {
      background: var(--primary);
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 50px;
      cursor: pointer;
      font-size: 1rem;
      margin-bottom: 20px;
      transition: var(--transition);
    }
    .show-button:hover { background: var(--primary-dark); }
  </style>
</head>
<body>
  <div class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
      <h2>Admin Panel</h2>
      <a href="#">Dashboard</a>
      <a href="#">Add Doctor</a>
      <a href="#">Doctors List</a>
      <a href="#">Appointments</a>
      <a href="#">Patients</a>
      <a href="#">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      @if($errors->any())
        <div style="margin-bottom:1rem; padding:12px; background:#fee2e2; color:#991b1b; border-radius:6px;">
          <strong>Error:</strong>
          <ul style="margin:0; padding-left:18px;">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      @if(session('success'))
        <div style="margin-bottom:1rem; padding:12px; background:#d1fae5; color:#065f46; border-radius:6px;">
          {{ session('success') }}
        </div>
      @endif
      <!-- Appointment Summary -->
      <div class="booking-summary">
        <h2>Booking Summary</h2>
        <div class="summary-cards">
          <div class="summary-card all {{ $filter === 'all' ? 'active' : '' }}">
            <h3>All Appointments</h3>
            <p class="count">{{ $totalCount }}</p>
            <a href="{{ route('admin.dashboard', ['filter' => 'all']) }}" class="card-link">View All</a>
          </div>
          <div class="summary-card pending {{ $filter === 'pending' ? 'active' : '' }}">
            <h3>Pending</h3>
            <p class="count">{{ $pendingCount }}</p>
            <a href="{{ route('admin.dashboard', ['filter' => 'pending']) }}" class="card-link">View Pending</a>
          </div>
          <div class="summary-card approved {{ $filter === 'approved' ? 'active' : '' }}">
            <h3>Approved</h3>
            <p class="count">{{ $approvedCount }}</p>
            <a href="{{ route('admin.dashboard', ['filter' => 'approved']) }}" class="card-link">View Approved</a>
          </div>
          <div class="summary-card rejected {{ $filter === 'rejected' ? 'active' : '' }}">
            <h3>Rejected</h3>
            <p class="count">{{ $rejectedCount }}</p>
            <a href="{{ route('admin.dashboard', ['filter' => 'rejected']) }}" class="card-link">View Rejected</a>
          </div>
        </div>
      </div>

      <!-- Appointments Table -->
      <div class="appointments-section">
        <h2>{{ ucfirst($filter) }} Appointments</h2>
        <table class="appointments-table">
          <thead>
            <tr>
              <th>Patient Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Department</th>
              <th>Preferred Date</th>
              <th>Status</th>
              <th>Message</th>
            </tr>
          </thead>
          <tbody>
            @forelse($appointments as $appointment)
              <tr>
                <td>{{ $appointment->firstName }} {{ $appointment->lastName }}</td>
                <td>{{ $appointment->email }}</td>
                <td>{{ $appointment->phone }}</td>
                <td>{{ $appointment->department }}</td>
                <td>{{ $appointment->preferredDate ? $appointment->preferredDate->format('M d, Y') : 'N/A' }}</td>
                <td><span class="status-badge status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></td>
                <td>{{ Str::limit($appointment->message, 30) }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center">No appointments found</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <h2>Doctors Management</h2>
      
      <!-- Button to show form -->
      <button class="show-button" onclick="toggleForm()">Register New Doctor</button>
      
      <!-- Doctor Form -->
      <div class="doctor-form" id="doctorForm">
        <form action="{{route('doctor.store')}}" method="POST">
          @csrf
          <label for="name">Full Name</label>
          <input type="text" name="name" id="name" placeholder="Doctor Name" required>

          <label for="email">Email</label>
          <input type="email" name="email" id="email" placeholder="Doctor Email" required>

          <label for="username">Username (optional)</label>
          <input type="text" name="username" id="username" placeholder="Username (optional)">


          <label for="specialty">Specialty</label>
          <select name="specialty" id="specialty" required>
            <option value="">Select Specialty</option>
            <option value="Cardiology">Cardiology</option>
            <option value="Neurology">Neurology</option>
            <option value="Orthopedics">Orthopedics</option>
            <option value="Pediatrics">Pediatrics</option>
          </select>

          <button type="submit">Add Doctor</button>
        </form>
      </div>

      <!-- Doctors Table -->
      <h2>Existing Doctors</h2>
      <table class="doctor-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Specialty</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($doctors as $doctor)
            <tr>
              <td>{{ $doctor->name }}</td>
              <td>{{ $doctor->email }}</td>
              <td>{{ $doctor->specialty }}</td>
              <td>
                <a href="{{ route('admin.doctor.edit', $doctor->id) }}" style="color: var(--primary); margin-right:10px;">Edit</a>
                <form action="{{ route('admin.doctor.delete', $doctor->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="color: var(--accent); border: none; background: none; cursor: pointer;"
                            onclick="return confirm('Are you sure you want to delete this doctor?')">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" style="text-align: center;">No doctors found</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <script>
    function toggleForm() {
      const form = document.getElementById('doctorForm');
      form.style.display = form.style.display === 'block' ? 'none' : 'block';
    }
  </script>
  <script>
    // Ensure CSRF token exists before submitting the doctor form. If token missing, prompt user to refresh.
    (function() {
      const form = document.querySelector('#doctorForm form');
      if (!form) return;
      form.addEventListener('submit', function(e) {
        const tokenInput = form.querySelector('input[name="_token"]');
        const token = tokenInput ? tokenInput.value : null;
        if (!token || token.length < 10) {
          e.preventDefault();
          alert('Your session may have expired. Please refresh the page and try again.');
          window.location.reload();
        }
      });
    })();
  </script>
</body>
</html>
