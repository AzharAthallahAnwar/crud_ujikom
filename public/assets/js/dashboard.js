    // Warna lembut untuk background chart
    const bgColor = (color) => ({
        backgroundColor: color + '22',
        borderColor: color,
        borderWidth: 2,
        tension: 0.4,
        fill: true
    });

    const ctx1 = document.getElementById('chartPenjualan');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: [1,2,3,4,5,6,7],
            datasets: [{ data: [10,20,15,25,20,30,40], ...bgColor('#6f42c1') }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: { display: false }, y: { display: false } } }
    });

    const ctx2 = document.getElementById('chartBarang');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: [1,2,3,4,5,6,7],
            datasets: [{ data: [5,15,10,20,15,25,30], ...bgColor('#dc3545') }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: { display: false }, y: { display: false } } }
    });

    const ctx3 = document.getElementById('chartMember');
    new Chart(ctx3, {
        type: 'line',
        data: {
            labels: [1,2,3,4,5,6,7],
            datasets: [{ data: [1,2,3,2,3,4,5], ...bgColor('#0dcaf0') }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: { display: false }, y: { display: false } } }
    });

    const ctx4 = document.getElementById('chartKasir');
    new Chart(ctx4, {
        type: 'line',
        data: {
            labels: [1,2,3,4,5,6,7],
            datasets: [{ data: [2,4,3,5,4,6,7], ...bgColor('#ffc107') }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: { display: false }, y: { display: false } } }
    });
