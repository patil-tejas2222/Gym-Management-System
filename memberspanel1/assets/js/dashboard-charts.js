function initDashboardCharts(score, weeklyLabels, weeklyData) {
    console.log("Score:", score); // Browser console mein check karne ke liye
    console.log("Weekly Data:", weeklyData);

    // 1. Consistency Score Chart (Doughnut)
    const ctx1 = document.getElementById('consistencyChart');
    if (ctx1) {
        new Chart(ctx1.getContext('2d'), {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [score, 100 - score],
                    backgroundColor: ['#5e72e4', '#f4f5f7'],
                    borderWidth: 0,
                    cutout: '85%'
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { legend: { display: false } },
                animation: { animateScale: true }
            }
        });
    }

    // 2. Weekly Activity Chart (Bar)
    const ctx2 = document.getElementById('weeklyChart');
    if (ctx2) {
        new Chart(ctx2.getContext('2d'), {
            type: 'bar',
            data: {
                labels: weeklyLabels,
                datasets: [{
                    label: 'Present',
                    data: weeklyData,
                    backgroundColor: '#2dce89',
                    borderRadius: 5,
                    barThickness: 20
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { 
                        beginAtZero: true, 
                        max: 1, 
                        ticks: { stepSize: 1, display: false },
                        grid: { display: false } 
                    },
                    x: { grid: { display: false } }
                },
                plugins: { legend: { display: false } }
            }
        });
    }
}