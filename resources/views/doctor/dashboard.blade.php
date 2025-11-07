<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Dashboard | Pulse Point Hospital</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary: #1e88e5;
      --primary-dark: #1565c0;
      --accent: #e53935;
      --success: #059669;
      --light: #f5f9ff;
      --dark: #333;
      --text: #444;
      --shadow: 0 4px 12px rgba(0,0,0,0.1);
      --transition: all 0.3s ease;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; background: var(--light); color: var(--text); }
    h1, h2, h3, h4 { color: var(--dark); }

    .dashboard { display: flex; min-height: 100vh; }
    .sidebar { width: 250px; background: var(--primary); color: white; display: flex; flex-direction: column; padding: 20px; }
    .sidebar h2 { font-size: 1.8rem; margin-bottom: 30px; }
    .sidebar a { color: white; text-decoration: none; padding: 12px 15px; border-radius: 8px; margin-bottom: 10px; display: block; transition: var(--transition); }
    .sidebar a:hover { background: var(--primary-dark); }

    .main-content { flex: 1; padding: 30px; background: var(--light); }
    .dashboard-header { background: white; padding: 20px; border-radius: 10px; box-shadow: var(--shadow); margin-bottom: 20px; }
    .dashboard-header h1 { font-size: 2rem; }
    .dashboard-header p { color: #4b5563; margin-top: 5px; }

    .summary-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
    .summary-card { background: white; padding: 20px; border-radius: 10px; box-shadow: var(--shadow); text-align: center; transition: var(--transition); cursor: pointer; }
    .summary-card:hover { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.15); }
    .summary-card h3 { font-size: 1.1rem; margin-bottom: 10px; }
    .summary-card .count { font-size: 2rem; font-weight: 600; color: var(--primary); }
    .summary-card.pending .count { color: #f59e0b; }
    .summary-card.approved .count { color: var(--success); }
    .summary-card.rejected .count { color: var(--accent); }

    .appointments-section { background: white; padding: 20px; border-radius: 10px; box-shadow: var(--shadow); overflow-x: auto; }
    .appointments-section h2 { margin-bottom: 15px; }
    .appointments-table { width: 100%; border-collapse: collapse; }
    .appointments-table th, .appointments-table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
    .appointments-table th { background: #f3f4f6; color: var(--dark); font-weight: 500; }
    .appointments-table tr:hover { background: #f0f8ff; }

    .status-badge { padding: 5px 10px; border-radius: 6px; font-size: 0.875rem; font-weight: 500; }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-approved { background: #d1fae5; color: #065f46; }
    .status-rejected { background: #fee2e2; color: #991b1b; }

    .btn { padding: 6px 12px; border-radius: 6px; font-size: 0.875rem; font-weight: 500; cursor: pointer; border: none; transition: var(--transition); }
    .btn-approve { background: var(--success); color: white; margin-right: 5px; }
    .btn-approve:hover { background: #047857; }
    .btn-delete { background: var(--accent); color: white; }
    .btn-delete:hover { background: #b91c1b; }

    .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #34d399; }

    @media(max-width:768px){
      .dashboard { flex-direction: column; }
      .sidebar { width: 100%; flex-direction: row; overflow-x: auto; }
      .sidebar a { flex: 1; text-align: center; }
      .main-content { padding: 15px; }
    }
  </style>
</head>

<body>
<div class="dashboard">
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Doctor Panel</h2>
    <a href="{{ route('doctor.dashboard') }}">Dashboard</a>
    <a href="#">Appointments</a>
    <a href="#">Profile</a>
    <a href="{{ route('logout') }}" 
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
      @csrf
    </form>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="dashboard-header">
      <h1>Welcome, our dear doctor</h1>
      <p>Here’s a summary of all appointments</p>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Booking Summary -->
    <div class="summary-cards">
      <div class="summary-card pending">
        <h3>Pending</h3>
        <p class="count">{{ $pendingCount }}</p>
      </div>
      <div class="summary-card approved">
        <h3>Approved</h3>
        <p class="count">{{ $approvedCount }}</p>
      </div>
      <div class="summary-card rejected">
        <h3>Rejected</h3>
        <p class="count">{{ $rejectedCount }}</p>
      </div>
    </div>

    <!-- Appointments Table -->
    <div class="appointments-section">
      <h2>Pending Appointments</h2>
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
            <th>Actions</th>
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
              <td>
                <span class="status-badge status-{{ $appointment->status }}">
                  {{ ucfirst($appointment->status) }}
                </span>
              </td>
              <td>{{ \Illuminate\Support\Str::limit($appointment->message, 30) }}</td>
              <td>
                <form action="{{ route('doctor.update', $appointment->id) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('PUT')
                  <button type="submit" name="status" value="approved" class="btn btn-approve">Approve</button>
                </form>

                <form action="{{ route('doctor.delete', $appointment->id) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-delete" onclick="return confirm('Delete this appointment?')">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" style="text-align:center;">No pending appointments</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
