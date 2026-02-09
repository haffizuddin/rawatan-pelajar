document.addEventListener('DOMContentLoaded', function () {
    // Fetch data and render charts
    fetch('api/data.php')
        .then(response => response.json())
        .then(data => {
            renderBarChart(data);
            renderLineChart(data);
        })
        .catch(err => console.error('Error fetching data:', err));

    // Search/filter functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase();
            const rows = document.querySelectorAll('#recordTable tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    // Delete functionality
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            if (!confirm('Adakah anda pasti mahu memadam rekod ini?')) return;

            fetch('api/data.php', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        // Remove row from table
                        const row = document.querySelector(`tr[data-id="${id}"]`);
                        if (row) row.remove();

                        // Renumber remaining rows
                        const rows = document.querySelectorAll('#recordTable tbody tr');
                        rows.forEach((r, i) => {
                            const firstTd = r.querySelector('td:first-child');
                            if (firstTd) firstTd.textContent = i + 1;
                        });

                        // Show empty message if no records left
                        if (rows.length === 0) {
                            const tbody = document.querySelector('#recordTable tbody');
                            tbody.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-4">Tiada rekod ditemui.</td></tr>';
                        }

                        // Reload page to refresh stats and charts
                        location.reload();
                    } else {
                        alert('Gagal memadam: ' + (result.error || 'Ralat tidak diketahui'));
                    }
                })
                .catch(() => alert('Ralat semasa memadam rekod.'));
        });
    });
});

/**
 * Bar Chart - Bilangan mengikut jenis sakit
 */
function renderBarChart(data) {
    const ctx = document.getElementById('chartJenisSakit');
    if (!ctx) return;

    // Count by jenis sakit category
    const categories = ['Demam', 'Sakit Kepala', 'Sakit Perut', 'Selsema/Batuk', 'Kecederaan Ringan', 'Lain-lain'];
    const counts = {};
    categories.forEach(c => counts[c] = 0);

    data.forEach(record => {
        const jenis = record.jenis_sakit;
        if (jenis.startsWith('Lain-lain')) {
            counts['Lain-lain']++;
        } else if (counts.hasOwnProperty(jenis)) {
            counts[jenis]++;
        }
    });

    const labels = categories;
    const values = categories.map(c => counts[c]);
    const colors = ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0', '#9966ff', '#c9cbcf'];

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Bilangan Kes',
                data: values,
                backgroundColor: colors,
                borderColor: colors.map(c => c),
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 }
                }
            }
        }
    });
}

/**
 * Line Chart - Trend rawatan 7 hari terakhir
 */
function renderLineChart(data) {
    const ctx = document.getElementById('chartTrend');
    if (!ctx) return;

    // Build last 7 days
    const days = [];
    const dayLabels = [];
    for (let i = 6; i >= 0; i--) {
        const d = new Date();
        d.setDate(d.getDate() - i);
        const dateStr = d.toISOString().slice(0, 10);
        days.push(dateStr);
        dayLabels.push(d.toLocaleDateString('ms-MY', { day: 'numeric', month: 'short' }));
    }

    // Count records per day
    const dayCounts = {};
    days.forEach(d => dayCounts[d] = 0);

    data.forEach(record => {
        const recordDate = record.tarikh.slice(0, 10);
        if (dayCounts.hasOwnProperty(recordDate)) {
            dayCounts[recordDate]++;
        }
    });

    const values = days.map(d => dayCounts[d]);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: dayLabels,
            datasets: [{
                label: 'Bilangan Rawatan',
                data: values,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 5,
                pointBackgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 }
                }
            }
        }
    });
}
