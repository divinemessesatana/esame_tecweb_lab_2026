const pcPE = document.getElementById('pieChartPE');
const lcPH = document.getElementById('lineChartPH');

// --- 1. CONFIGURATION DU PIE CHART ---
if (pcPE && window.chartProjEmp) {
    let dataPie   = window.chartProjEmp;
    let labelsPie = dataPie.map(d => d.label);
    let countsPie = dataPie.map(d => d.value);

    new Chart(pcPE, {
        type: 'pie',
        data: {
            labels: labelsPie,
            datasets: [{
                label: 'Numero di Progetti',
                data: countsPie,
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                },
                title: {
                    display: true,
                    text: 'Numero di Employee per Numero di Projects',
                }
            },
        }
    });
}

// --- 2. CONFIGURATION DU LINE CHART (Top Employee) ---
if (lcPH && window.chartProjHours) {
    const chartProjHoursData = window.chartProjHours;

    new Chart(lcPH, {
        type: 'line',
        data: {
            labels: chartProjHoursData.labels, // Reçoit les mois fournis par le HomeController
            datasets: [{
                label: 'Ore lavorate',
                data: chartProjHoursData.data, // Reçoit les heures associées fournies par le HomeController
                borderWidth: 3,
                borderColor: '#36a2eb',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                fill: true,
                tension: 0.2, // Donne une légère courbure élégante
                pointStyle: 'circle',
                pointRadius: 6,
                pointHoverRadius: 10
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true },
                title: {
                    display: true,
                    text: `Top Employee: ${chartProjHoursData.label || 'Nessun dato'}`, 
                },
                tooltip: {
                    callbacks: {
                        label: ctx => `${ctx.dataset.label}: ${ctx.parsed.y}h`,
                    }
                }
            },
            scales: {
                x: {
                    title: { display: true, text: 'Mese-Anno' },
                },
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Ore' },
                    ticks: { callback: val => `${val}h` },
                }
            },
        }
    });
}