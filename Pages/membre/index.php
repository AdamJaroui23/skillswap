<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Dashboard</title>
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
    .btn-secondary { background: #e2e8f0; color: #0f172a; }
    .btn-secondary:hover { background: #cbd5e1; }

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

    /* Courses */
    .course-list { list-style: none; }
    .course-list li { margin-bottom: 18px; }
    .course-list li:last-child { margin-bottom: 0; }

    .course-meta {
      display: flex;
      justify-content: space-between;
      font-size: 0.9rem;
      margin-bottom: 6px;
    }

    .progress {
      width: 100%;
      height: 8px;
      background: #e2e8f0;
      border-radius: 999px;
      overflow: hidden;
    }

    .progress span {
      display: block;
      height: 100%;
      background: #4f46e5;
      border-radius: 999px;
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
    <div class="brand">MySpace</div>
    <nav>
      <a href="index.php" class="active">Home</a>
      <a href="#">My Courses</a>
      <a href="#">Messages</a>
      <a href="#">Profile</a>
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
        <h1>Welcome back, Sarah!</h1>
        <p>Here's what's happening with your account today.</p>
      </div>
      <div class="user-badge">
        <div class="avatar">S</div>
        <span>Sarah Benali</span>
      </div>
    </header>

    <!-- Stats -->
    <section class="stats">
      <div class="stat-card">
        <div class="label">Active courses</div>
        <div class="value">4</div>
        <div class="change up">2 due this week</div>
      </div>
      <div class="stat-card">
        <div class="label">Overall progress</div>
        <div class="value">68%</div>
        <div class="change up">+6% this month</div>
      </div>
      <div class="stat-card">
        <div class="label">Unread messages</div>
        <div class="value">3</div>
        <div class="change down">1 needs reply</div>
      </div>
      <div class="stat-card">
        <div class="label">Certificates</div>
        <div class="value">2</div>
        <div class="change up">1 new this week</div>
      </div>
    </section>

    <div class="two-col">

      <!-- Left column -->
      <div>
        <section class="panel">
          <div class="panel-header">
            <h2>My courses</h2>
            <a href="#" class="btn btn-small">Continue learning</a>
          </div>
          <ul class="course-list">
            <li>
              <div class="course-meta"><span>Web Development Basics</span><span>80%</span></div>
              <div class="progress"><span style="width: 80%"></span></div>
            </li>
            <li>
              <div class="course-meta"><span>Data Analysis with Excel</span><span>55%</span></div>
              <div class="progress"><span style="width: 55%"></span></div>
            </li>
            <li>
              <div class="course-meta"><span>Project Management Fundamentals</span><span>40%</span></div>
              <div class="progress"><span style="width: 40%"></span></div>
            </li>
            <li>
              <div class="course-meta"><span>Professional Communication</span><span>100%</span></div>
              <div class="progress"><span style="width: 100%"></span></div>
            </li>
          </ul>
        </section>

        <section class="panel">
          <div class="panel-header">
            <h2>Upcoming deadlines</h2>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Task</th>
                  <th>Course</th>
                  <th>Due</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Build a landing page</td>
                  <td>Web Development Basics</td>
                  <td>Dec 30, 2026</td>
                  <td><span class="badge badge-yellow">In progress</span></td>
                </tr>
                <tr>
                  <td>Excel pivot quiz</td>
                  <td>Data Analysis with Excel</td>
                  <td>Jan 2, 2027</td>
                  <td><span class="badge badge-blue">Not started</span></td>
                </tr>
                <tr>
                  <td>Project charter draft</td>
                  <td>Project Management</td>
                  <td>Jan 8, 2027</td>
                  <td><span class="badge badge-green">Submitted</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>

      <!-- Right column -->
      <div>
        <section class="panel">
          <div class="panel-header">
            <h2>Profile</h2>
            <a href="#" class="btn btn-small btn-secondary">Edit</a>
          </div>
          <ul class="activity-list">
            <li>Name <small>Sarah Benali</small></li>
            <li>Email <small>sarah@example.com</small></li>
            <li>Member since <small>March 2026</small></li>
            <li>Membership <span class="badge badge-green">Premium</span></li>
          </ul>
        </section>

        <section class="panel">
          <div class="panel-header">
            <h2>Recent activity</h2>
          </div>
          <ul class="activity-list">
            <li>Completed "Professional Communication" <small>Today, 09:15</small></li>
            <li>Submitted project charter draft <small>Yesterday</small></li>
            <li>New message from your tutor <small>2 days ago</small></li>
          </ul>
        </section>
      </div>

    </div>

  </main>
</div>

</body>
</html>