document.addEventListener("DOMContentLoaded", () => {
  const ctx = document.getElementById("ventasChart").getContext("2d");

  new Chart(ctx, {
    type: "line",
    data: {
      labels: labels,
      datasets: [
        {
          label: "Ventas últimos 7 días",
          data: valores,
          borderColor: "#6f4e37",
          backgroundColor: "rgba(111, 78, 55, 0.2)",
          tension: 0.4,
          fill: true,
        },
      ],
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
      },
    },
  });
});
