<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
      background: #f1f5f9;
      color: #0f172a;
      line-height: 1.5;
      min-height: 100vh;
    }

    a { color: #4f46e5; text-decoration: none; }
    a:hover { text-decoration: underline; }

    .btn {
      display: inline-block;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #4f46e5;
      color: #fff;
      font-size: 1rem;
      font-weight: 600;
      font-family: inherit;
      cursor: pointer;
      text-align: center;
    }
    .btn:hover { background: #4338ca; text-decoration: none; }
    .btn-small { padding: 6px 12px; font-size: 0.85rem; }

    /* Layout */
    .dashboard { display: flex; min-height: 100vh; }

    .sidebar {
      width: 240px;
      flex-shrink: 0;
      background: #0f172a;
      color: #cbd5e1;
      padding: 24px 16px;
      display: flex;
      flex-direction: column;
    }

    .brand { color: #fff; font-size: 1.25rem; font-weight: 700; padding: 8px 12px 24px; }

    .sidebar nav a {
      display: block;
      color: #cbd5e1;
      padding: 10px 12px;
      border-radius: 8px;
      margin-bottom: 4px;
      font-size: 0.95rem;
    }

    .sidebar nav a:hover,
    .sidebar nav a.active { background: #1e293b; color: #fff; text-decoration: none; }

    .sidebar .logout { margin-top: auto; }
    .sidebar .logout a { color: #fca5a5; }

    .main { flex: 1; padding: 32px; min-width: 0; }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
      background: #fff;
      padding: 16px 24px;
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
      margin-bottom: 28px;
    }

    .topbar h1 { font-size: 1.4rem; }
    .topbar p { color: #64748b; font-size: 0.9rem; }

    .user-badge { display: flex; align-items: center; gap: 10px; font-weight: 600; }

    .avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: #4f46e5;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
    }

    /* Stats */
    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 28px;
    }

    .stat-card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }

    .stat-card .label { color: #64748b; font-size: 0.9rem; }
    .stat-card .value { font-size: 1.8rem; font-weight: 700; margin-top: 4px; }
    .stat-card .change { font-size: 0.85rem; margin-top: 4px; }
    .up { color: #16a34a; }
    .down { color: #dc2626; }

    /* Panels */
    .panel {
      background: #fff;
      border-radius: 12px;
      padding: 24px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
      margin-bottom: 28px;
    }

    .panel-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 16px;
    }

    .panel h2 { font-size: 1.2rem; }

    .two-col {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 28px;
      align-items: start;
    }

    /* Table */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 0.95rem; }

    th, td {
      text-align: left;
      padding: 12px;
      border-bottom: 1px solid #e2e8f0;
      white-space: nowrap;
    }

    th {
      color: #64748b;
      font-weight: 600;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    .action-links a { margin-right: 12px; font-size: 0.9rem; }

    /* Badges */
    .badge {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 600;
    }
    .badge-green { background: #dcfce7; color: #166534; }
    .badge-yellow { background: #fef9c3; color: #854d0e; }
    .badge-red { background: #fee2e2; color: #991b1b; }
    .badge-blue { background: #dbeafe; color: #1e40af; }

    /* Lists */
    .activity-list { list-style: none; }

    .activity-list li {
      padding: 12px 0;
      border-bottom: 1px solid #e2e8f0;
      font-size: 0.95rem;
    }

    .activity-list li:last-child { border-bottom: none; }
    .activity-list small { color: #64748b; display: block; }

    /* Responsive */
    @media (max-width: 900px) {
      .two-col { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
      .dashboard { flex-direction: column; }
      .sidebar { width: 100%; padding: 16px; }
      .sidebar nav { display: flex; flex-wrap: wrap; gap: 6px; }
      .sidebar nav a { margin-bottom: 0; }
      .sidebar .logout { margin-top: 12px; }
      .main { padding: 20px; }
    }
  </style>
</head>
<body>

<div class="dashboard">

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="brand">AdminPanel</div>
    <nav>
      <a href="index.php" class="active">Dashboard</a>
      <a href="#">Users</a>
      <a href="#">Roles &amp; Permissions</a>
      <a href="#">Reports</a>
      <a href="#">Settings</a>
    </nav>
    <div class="logout">
      <nav>
        <a href="../logout.php">Log out</a>
      </nav>
    </div>
  </aside>

  <!-- Main content -->
  <main class="main">

    <header class="topbar">
      <div>
        <h1>Admin Dashboard</h1>
        <p>Overview of users and system activity</p>
      </div>
      <div class="user-badge">
        <div class="avatar">A</div>
        <span>Administrator</span>
      </div>
    </header>

    <!-- Stats -->
    <section class="stats">
      <div class="stat-card">
        <div class="label">Total users</div>
        <div class="value">12,480</div>
        <div class="change up">+4.2% this month</div>
      </div>
      <div class="stat-card">
        <div class="label">Active sessions</div>
        <div class="value">936</div>
        <div class="change up">+1.8% today</div>
      </div>
      <div class="stat-card">
        <div class="label">Pending approvals</div>
        <div class="value">27</div>
        <div class="change down">+5 since yesterday</div>
      </div>
      <div class="stat-card">
        <div class="label">Support tickets</div>
        <div class="value">14</div>
        <div class="change up">-3 resolved today</div>
      </div>
    </section>

    <!-- Users table -->
    <section class="panel">
      <div class="panel-header">
        <h2>Recent users</h2>
        <a href="#" class="btn btn-small">+ Add user</a>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Joined</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Sarah Benali</td>
              <td>sarah@example.com</td>
              <td>Member</td>
              <td><span class="badge badge-green">Active</span></td>
              <td>Dec 26, 2026</td>
              <td class="action-links"><a href="#">Edit</a><a href="#">Suspend</a></td>
            </tr>
            <tr>
              <td>Youssef Amrani</td>
              <td>youssef@example.com</td>
              <td>Editor</td>
              <td><span class="badge badge-yellow">Pending</span></td>
              <td>Dec 25, 2026</td>
              <td class="action-links"><a href="#">Approve</a><a href="#">Delete</a></td>
            </tr>
            <tr>
              <td>Lina Cherkaoui</td>
              <td>lina@example.com</td>
              <td>Member</td>
              <td><span class="badge badge-red">Suspended</span></td>
              <td>Dec 22, 2026</td>
              <td class="action-links"><a href="#">Restore</a><a href="#">Delete</a></td>
            </tr>
            <tr>
              <td>Karim Tazi</td>
              <td>karim@example.com</td>
              <td>Admin</td>
              <td><span class="badge badge-blue">Staff</span></td>
              <td>Dec 19, 2026</td>
              <td class="action-links"><a href="#">Edit</a><a href="#">Demote</a></td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Activity + system status -->
    <div class="two-col">
      <section class="panel">
        <div class="panel-header">
          <h2>Recent activity</h2>
        </div>
        <ul class="activity-list">
          <li>New user registered: Sarah Benali <small>10 minutes ago</small></li>
          <li>Role changed to Editor for Youssef Amrani <small>1 hour ago</small></li>
          <li>Backup completed successfully <small>3 hours ago</small></li>
          <li>Account suspended: Lina Cherkaoui <small>Yesterday, 18:40</small></li>
        </ul>
      </section>

      <section class="panel">
        <div class="panel-header">
          <h2>System status</h2>
        </div>
        <ul class="activity-list">
          <li>Server <span class="badge badge-green">Online</span></li>
          <li>Database <span class="badge badge-green">Healthy</span></li>
          <li>Email service <span class="badge badge-yellow">Delayed</span></li>
          <li>Storage <small>68% used</small></li>
        </ul>
      </section>
    </div>

  </main>
</div>

</body>
</html>