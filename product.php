<?php include 'header.php'; ?>

      <div class="main-content flex-1 p-6">
        <!-- Header -->
        <div class="flex justify-between items-center bg-slate-950">
          <h1 class="text-2xl font-semibold">Overview</h1>

          <select id="timeRange"
            class="bg-slate-800 px-4 py-2 rounded text-sm outline-none">
            <option value="month">This Month</option>
            <option value="lastMonth">Last Month</option>
            <option value="year">This Year</option>
          </select>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">

          <div class="stat-card bg-sky-400 p-4 m-4">
            <p>Total Revenue</p>
            <h2 id="revenue">৳0</h2>
          </div>

          <div class="stat-card bg-slate-950 p-4 m-4">
            <p>Total Expenses</p>
            <h2 id="expenses">৳0</h2>
          </div>

          <div class="stat-card bg-slate-950 p-4 m-4">
            <p>Total Clients</p>
            <h2 id="clients">0</h2>
          </div>

          <div class="stat-card bg-slate-950 p-4 m-4">
            <p>Active Projects</p>
            <h2 id="projects">0</h2>
          </div>

        </div>

        <!-- Chart -->
        <div class="bg-slate-800 p-6 rounded-xl">
          <h3 class="mb-4 font-medium">Revenue vs Expenses</h3>
          <canvas id="chart" height="120"></canvas>
        </div>
        <!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-5">

<div class="card">
  <p>Total Revenue</p>
  <h3 id="revenue">৳0</h3>
</div>

<div class="card">
  <p>Total Expenses</p>
  <h3 id="expenses">৳0</h3>
</div>

<div class="card">
  <p>Net Profit</p>
  <h3 id="profit" class="text-green-400">৳0</h3>
</div>

<div class="card">
  <p>Active Clients</p>
  <h3 id="clients">0</h3>
</div>

</div>

<!-- Chart + Projects -->
<div class="grid md:grid-cols-2 gap-6">

<div class="bg-slate-800 rounded-xl p-5">
  <h4 class="mb-4">Revenue vs Expenses</h4>
  <canvas id="chart" height="150"></canvas>
</div>

<div class="bg-slate-800 rounded-xl p-5">
  <h4 class="mb-4">Project Status</h4>
  <ul class="space-y-2 text-sm">
    <li>🟢 Active: <span id="activeProjects"></span></li>
    <li>✅ Completed: <span id="completedProjects"></span></li>
    <li>📦 Total: <span id="totalProjects"></span></li>
  </ul>
</div>

</div>

<!-- Recent Invoices -->
<div class="bg-slate-800 rounded-xl p-5">
<h4 class="mb-4">Recent Invoices</h4>

<table class="w-full text-sm">
<thead class="text-left text-slate-400">
<tr>
<th>ID</th><th>Client</th><th>Amount</th><th>Status</th>
</tr>
</thead>
<tbody id="invoiceTable"></tbody>
</table>
</div>
      </div>
    </main>
  </div>

  <script src="script.js"></script>

  <style>
    .stat-card {
      @apply bg-slate-800 rounded-xl p-5 space-y-2;
    }

    .stat-card h2 {
      @apply text-2xl font-bold text-blue-500;
    }
  </style>

</body>

</html>