/**
 * Interactive Chart.js dashboards for CISF Statistics template.
 */
(function () {
	'use strict';
	if (typeof Chart === 'undefined') return;

	const en = (window.cisfStatsConfig && window.cisfStatsConfig.lang) === 'en';
	const emerald = '#0f4c3a';
	const navy = '#0b2545';
	const gold = '#d4a024';

	const baseOpts = {
		responsive: true,
		maintainAspectRatio: false,
		plugins: { legend: { display: false } },
		scales: {
			x: { grid: { color: 'rgba(15,23,42,0.06)' } },
			y: { grid: { color: 'rgba(15,23,42,0.06)' } },
		},
	};
	const pieOpts = {
		responsive: true,
		maintainAspectRatio: false,
		plugins: {
			legend: {
				position: 'bottom',
				labels: { usePointStyle: true, padding: 14 },
			},
		},
	};

	const mk = (id, cfg) => {
		const el = document.getElementById(id);
		if (el) new Chart(el, cfg);
	};

	mk('chartZakatPie', {
		type: 'pie',
		data: {
			labels: en ? ['Income', 'Trade', 'Fitrah', 'Agriculture', 'Others'] : ['Penghasilan', 'Perdagangan', 'Fitrah', 'Pertanian', 'Lainnya'],
			datasets: [{ data: [54, 22, 14, 6, 4], backgroundColor: [emerald, '#166e53', gold, '#64748b', navy], borderWidth: 0 }],
		},
		options: pieOpts,
	});

	mk('chartZakatBar', {
		type: 'bar',
		data: {
			labels: ['2019', '2020', '2021', '2022', '2023', '2024'],
			datasets: [{ data: [10.2, 12.4, 17.5, 22.4, 27.7, 33], backgroundColor: emerald, borderRadius: 6 }],
		},
		options: baseOpts,
	});

	mk('chartWakafPie', {
		type: 'pie',
		data: {
			labels: en ? ['Productive Land', 'Non-Productive', 'In Process'] : ['Lahan Produktif', 'Non-Produktif', 'Dalam Proses'],
			datasets: [{ data: [56, 30, 14], backgroundColor: [emerald, '#dc2626', gold], borderWidth: 0 }],
		},
		options: pieOpts,
	});

	mk('chartWakafLine', {
		type: 'line',
		data: {
			labels: ['2020', '2021', '2022', '2023', '2024'],
			datasets: [{ data: [0.4, 0.62, 0.87, 1.2, 1.4], borderColor: emerald, backgroundColor: 'rgba(15,76,58,0.1)', fill: true, tension: 0.35 }],
		},
		options: baseOpts,
	});

	mk('chartFinanceLine', {
		type: 'line',
		data: {
			labels: ['2019', '2020', '2021', '2022', '2023', '2024'],
			datasets: [{ data: [538, 593, 674, 728, 794, 868], borderColor: navy, backgroundColor: 'rgba(11,37,69,0.1)', fill: true, tension: 0.35 }],
		},
		options: baseOpts,
	});

	mk('chartFinancingPie', {
		type: 'pie',
		data: {
			labels: en ? ['Murabahah', 'Musyarakah', 'Mudharabah', 'Others'] : ['Murabahah', 'Musyarakah', 'Mudharabah', 'Lainnya'],
			datasets: [{ data: [48, 29, 13, 10], backgroundColor: [navy, emerald, gold, '#94a3b8'], borderWidth: 0 }],
		},
		options: pieOpts,
	});

	mk('chartLiteracyBar', {
		type: 'bar',
		data: {
			labels: en ? ['Islamic Literacy', 'General Literacy', 'Target 2030'] : ['Literasi Syariah', 'Literasi Umum', 'Target 2030'],
			datasets: [{ data: [9.1, 49.6, 75], backgroundColor: ['#dc2626', gold, emerald], borderRadius: 6 }],
		},
		options: baseOpts,
	});
})();
