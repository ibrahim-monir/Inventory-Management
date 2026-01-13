import { dashboardData } from "./data.js";

const d = dashboardData.month;

document.getElementById("revenue").textContent = `৳${d.revenue}`;
document.getElementById("expenses").textContent = `৳${d.expenses}`;
document.getElementById("profit").textContent = `৳${d.revenue - d.expenses}`;
document.getElementById("clients").textContent = d.clients.active;

document.getElementById("activeProjects").textContent = d.projects.active;
document.getElementById("completedProjects").textContent = d.projects.completed;
document.getElementById("totalProjects").textContent = d.projects.total;

// Invoices
const tbody = document.getElementById("invoiceTable");
d.invoices.forEach(inv => {
  tbody.innerHTML += `
    <tr class="border-t border-slate-700">
      <td>${inv.id}</td>
      <td>${inv.client}</td>
      <td>৳${inv.amount}</td>
      <td class="${inv.status === 'Paid' ? 'text-green-400' : 'text-yellow-400'}">
        ${inv.status}
      </td>
    </tr>
  `;
});
