function drawFuzzyLineChart(canvasId, title, labels, datasets) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: { labels, datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                title: { display: true, text: title, font: { size: 15, weight: 'bold' } }
            },
            scales: {
                y: { min: 0, max: 1, title: { display: true, text: 'Derajat Keanggotaan μ' } },
                x: { title: { display: true, text: 'Nilai' } }
            },
            elements: { point: { radius: 0 }, line: { tension: 0 } }
        }
    });
}

function datasetsFromCurve(curve, names) {
    return names.map(name => ({
        label: name.charAt(0).toUpperCase() + name.slice(1),
        data: curve[name],
        borderWidth: 3,
        fill: false
    }));
}
