<?php include 'header.php'; ?>


      <div class="main-content flex-1 p-6">
        <!-- Content -->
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
  <h3 id="netProfit">৳0</h3>
</div>


<div class="card">
  <p>New Customers</p>
  <h3 id="newCustomers">0</h3>
</div>
</div>
      </div>

      

   



<?php include 'footer.php'; ?>