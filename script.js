const data = {
  month: {
    revenue: 155000,
    expenses: 16775,
    clients: 3,
    projects: 3
  },
  lastMonth: {
    revenue: 98000,
    expenses: 22500,
    clients: 2,
    projects: 1
  },
  year: {
    revenue: 720000,
    expenses: 120000,
    clients: 12,
    projects: 8
  }
};

const revenueEl = document.getElementById("revenue");
const expensesEl = document.getElementById("expenses");
const clientsEl = document.getElementById("clients");
const projectsEl = document.getElementById("projects");
const range = document.getElementById("timeRange");
const canvas = document.getElementById("chart");
const ctx = canvas.getContext("2d");

function drawChart(rev, exp) {
  ctx.clearRect(0, 0, canvas.width, canvas.height);

  const max = Math.max(rev, exp);
  const scale = canvas.height / max;

  ctx.fillStyle = "#3b82f6";
  ctx.fillRect(100, canvas.height - rev * scale, 100, rev * scale);

  ctx.fillStyle = "#ef4444";
  ctx.fillRect(260, canvas.height - exp * scale, 100, exp * scale);

  ctx.fillStyle = "#cbd5f5";
  ctx.fillText("Revenue", 120, canvas.height - 5);
  ctx.fillText("Expenses", 270, canvas.height - 5);
}

function updateUI(type) {
  const d = data[type];
  revenueEl.textContent = `৳${d.revenue.toLocaleString()}`;
  expensesEl.textContent = `৳${d.expenses.toLocaleString()}`;
  clientsEl.textContent = d.clients;
  projectsEl.textContent = d.projects;
  drawChart(d.revenue, d.expenses);
}

range.addEventListener("change", e => updateUI(e.target.value));

updateUI("month");



document.querySelectorAll(".submenu-toggle").forEach(btn => {
  btn.addEventListener("click", () => {
    const submenu = btn.nextElementSibling;
    const icon = btn.querySelector("svg");

    submenu.classList.toggle("hidden");
    icon.classList.toggle("rotate-180");
  });
});

