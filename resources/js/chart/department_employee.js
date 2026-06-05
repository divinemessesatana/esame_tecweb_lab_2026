const bcDE = document.getElementById('barChartDE');
const lcDE = document.getElementById('lineChartDE');
const dcDE = document.getElementById('doughnutChartDE');

// --- 1. BAR CHART (Dipendenti per Department) ---
if (bcDE && window.chartDepEmp && window.chartDepEmp.length > 0) {
    let dataBar   = window.chartDepEmp;
    let labelsBar = dataBar.map(d => d.department);
    let countsBar = dataBar.map(d => d.count);

    new Chart(bcDE, {
        type: 'bar',
        data: {
            labels: labelsBar,
            datasets: [{
                label: 'Numero di Employee',
                data: countsBar,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1,
                borderRadius: 5,
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
            plugins: {
                legend: { display: true },
                title: { display: true, text: 'Numero di Employee per Department' },
                datalabels: { display: false }
            },
        }
    });
}

// --- 2. LINE CHART (Crescita Cumulativa) ---
if (lcDE && window.chartGrowth && window.chartGrowth.datasets && window.chartGrowth.datasets.length > 0) {
    let dataLine   = window.chartGrowth;
    let labelsLine = dataLine.labels;

    new Chart(lcDE, {
        type: 'line',
        data: { 
            labels: labelsLine, 
            datasets: dataLine.datasets.map((dept, i) => ({
                label:           dept.department,
                data:            dept.data,
                fill:            false,
                tension:         0.3,
                pointStyle:      ['circle','triangle','rect','rectRot','star'][i % 5],
                pointRadius:     5,
                pointHoverRadius:10,
            }))
        },
        options: {
            responsive: true,
            scales: {
                x: { title: { display: true, text: 'Data di creazione' } },
                y: { beginAtZero: true, title: { display: true, text: 'Numero dipendenti (cumulativo)' }, ticks: { precision: 0 } }
            },
            plugins: {
                legend: { display: true },
                title: { display: true, text: 'Top 5 Dipartimenti – Crescita cumulativa dipendenti' },
                datalabels: { display: false }
            },
        }
    });
}

// --- 3. DOUGHNUT CHART (Genere) ---
if (dcDE && window.chartGender && window.chartGender.length > 0) {
    let dataDoughnut   = window.chartGender;
    let labelsDoughnut = dataDoughnut.map(d => d.label);
    let countsDoughnut = dataDoughnut.map(d => d.count);

    const colorMap = {
        'Maschio':         { bg: 'rgba(75, 192, 192, 0.2)',  border: 'rgb(75, 192, 192)' },
        'Femmina':         { bg: 'rgba(255, 99, 132, 0.2)',  border: 'rgb(255, 99, 132)'},
        'Non specificato': { bg: 'rgba(201, 203, 207, 0.2)', border: 'rgb(201, 203, 207)' },
    };

    const backgroundColors = labelsDoughnut.map(l => colorMap[l]?.bg || 'rgba(130, 130, 130, 0.2)');
    const borderColors     = labelsDoughnut.map(l => colorMap[l]?.border || 'rgb(130, 130, 130)');

    new Chart(dcDE, {
        type: 'doughnut',
        data: {
            labels: labelsDoughnut,
            datasets: [{
                label: 'Numero di dipendenti',
                data: countsDoughnut,
                backgroundColor: backgroundColors,
                borderColor: borderColors,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true },
                title: { display: true, text: 'Numero di Employee per Genere' },
                tooltip: {
                    callbacks: {
                        label: ctx => {
                            const percentage = window.chartGender[ctx.dataIndex]?.percentage || 0;
                            return `${ctx.label}: ${ctx.parsed} (${percentage}%)`;
                        }
                    }
                },
                datalabels: { display: false }
            }
        }
    });
}