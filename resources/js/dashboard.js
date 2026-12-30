import ApexCharts from 'apexcharts';

// Apply saved theme & sidebar state immediately
if (localStorage.getItem('vx-theme') === 'dark') {
    document.documentElement.classList.add('vuexy-dark');
}
if (localStorage.getItem('vx-sidebar') === 'collapsed') {
    document.documentElement.classList.add('sidebar-collapsed');
}

const isDark = () => document.documentElement.classList.contains('vuexy-dark');

const chartInstances = [];

const renderCharts = () => {
    // Destroy previous instances before re-rendering on theme change
    while (chartInstances.length) {
        chartInstances.pop().destroy();
    }

    const dark = isDark();
    const textColor = dark ? '#acabc1' : '#6d6b77';
    const headingColor = dark ? '#cfcde4' : '#444050';
    const gridColor = dark ? '#44485e' : '#e6e6e8';

    document.querySelectorAll('[data-vx-chart]').forEach((el) => {
        const type = el.getAttribute('data-vx-chart');
        let payload = {};
        try {
            payload = JSON.parse(el.getAttribute('data-chart-payload') || '{}');
        } catch {
            return;
        }

        let options = null;

        if (type === 'pool-bar') {
            options = {
                chart: {
                    type: 'bar',
                    height: 290,
                    stacked: true,
                    toolbar: { show: false },
                    fontFamily: 'Public Sans, sans-serif',
                    background: 'transparent',
                },
                colors: ['#7367f0', dark ? '#3c4054' : '#d8d6f9'],
                plotOptions: {
                    bar: {
                        columnWidth: '42%',
                        borderRadius: 6,
                        borderRadiusApplication: 'end',
                        borderRadiusWhenStacked: 'last',
                    },
                },
                series: [
                    { name: 'Allocated GPUs', data: payload.allocated || [] },
                    { name: 'Available GPUs', data: payload.available || [] },
                ],
                xaxis: {
                    categories: payload.labels || [],
                    labels: { style: { colors: textColor, fontSize: '12px' } },
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                },
                yaxis: {
                    labels: { style: { colors: textColor, fontSize: '12px' } },
                },
                grid: {
                    borderColor: gridColor,
                    strokeDashArray: 4,
                },
                dataLabels: { enabled: false },
                legend: {
                    position: 'top',
                    horizontalAlign: 'left',
                    labels: { colors: textColor },
                    markers: { radius: 4 },
                },
                tooltip: {
                    theme: dark ? 'dark' : 'light',
                },
            };
        } else if (type === 'utilization-radial') {
            const pct = Number(payload.value || 0);
            options = {
                chart: {
                    type: 'radialBar',
                    height: 270,
                    fontFamily: 'Public Sans, sans-serif',
                    background: 'transparent',
                },
                series: [pct],
                labels: ['Fleet Utilized'],
                colors: ['#7367f0'],
                plotOptions: {
                    radialBar: {
                        startAngle: -135,
                        endAngle: 135,
                        hollow: { size: '64%' },
                        track: {
                            background: dark ? '#3c4054' : '#ebebed',
                            strokeWidth: '100%',
                        },
                        dataLabels: {
                            name: {
                                fontSize: '13px',
                                color: textColor,
                                offsetY: 22,
                            },
                            value: {
                                fontSize: '34px',
                                fontWeight: 600,
                                color: headingColor,
                                offsetY: -12,
                                formatter: (val) => `${val}%`,
                            },
                        },
                    },
                },
                stroke: { dashArray: 6 },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        shadeIntensity: 0.4,
                        gradientToColors: ['#00bad1'],
                        stops: [0, 100],
                    },
                },
            };
        } else if (type === 'model-donut') {
            options = {
                chart: {
                    type: 'donut',
                    height: 270,
                    fontFamily: 'Public Sans, sans-serif',
                    background: 'transparent',
                },
                series: payload.series || [],
                labels: payload.labels || [],
                colors: ['#7367f0', '#28c76f', '#00bad1', '#ff9f43', '#ff4c51'],
                stroke: {
                    colors: [dark ? '#2f3349' : '#ffffff'],
                    width: 3,
                },
                dataLabels: { enabled: false },
                legend: {
                    position: 'bottom',
                    labels: { colors: textColor },
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total GPUs',
                                    color: textColor,
                                    formatter: (w) => w.globals.seriesTotals.reduce((a, b) => a + b, 0),
                                },
                                value: {
                                    color: headingColor,
                                    fontWeight: 600,
                                },
                            },
                        },
                    },
                },
                tooltip: {
                    theme: dark ? 'dark' : 'light',
                },
            };
        } else if (type === 'workload-bar') {
            options = {
                chart: {
                    type: 'bar',
                    height: 270,
                    toolbar: { show: false },
                    fontFamily: 'Public Sans, sans-serif',
                    background: 'transparent',
                },
                colors: ['#7367f0', '#00bad1', '#28c76f', '#ff9f43', '#ff4c51', '#808390'],
                plotOptions: {
                    bar: {
                        distributed: true,
                        borderRadius: 6,
                        columnWidth: '48%',
                    },
                },
                series: [{ name: 'Workloads', data: payload.series || [] }],
                xaxis: {
                    categories: payload.labels || [],
                    labels: { style: { colors: textColor, fontSize: '12px' } },
                    axisBorder: { show: false },
                },
                yaxis: {
                    labels: { style: { colors: textColor, fontSize: '12px' } },
                },
                grid: { borderColor: gridColor, strokeDashArray: 4 },
                legend: { show: false },
                dataLabels: { enabled: false },
                tooltip: { theme: dark ? 'dark' : 'light' },
            };
        }

        if (options) {
            const chart = new ApexCharts(el, options);
            chart.render();
            chartInstances.push(chart);
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    // 1. Desktop sidebar collapse
    document.querySelectorAll('[data-sidebar-collapse]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const collapsed = document.documentElement.classList.toggle('sidebar-collapsed');
            localStorage.setItem('vx-sidebar', collapsed ? 'collapsed' : 'expanded');
            setTimeout(() => window.dispatchEvent(new Event('resize')), 260);
        });
    });

    // 2. Mobile sidebar drawer
    const sidebar = document.querySelector('[data-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const toggleMobile = (open) => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
    };
    document.querySelectorAll('[data-mobile-sidebar-open]').forEach((btn) =>
        btn.addEventListener('click', () => toggleMobile(true))
    );
    document.querySelectorAll('[data-mobile-sidebar-close]').forEach((btn) =>
        btn.addEventListener('click', () => toggleMobile(false))
    );

    // 3. Light / Dark theme toggle
    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const dark = document.documentElement.classList.toggle('vuexy-dark');
            localStorage.setItem('vx-theme', dark ? 'dark' : 'light');
            renderCharts();
        });
    });

    // 4. Dropdown menus
    const closeDropdowns = () => {
        document.querySelectorAll('[data-dropdown-panel]').forEach((p) => p.classList.add('hidden'));
    };
    document.querySelectorAll('[data-dropdown-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const target = trigger.getAttribute('data-dropdown-trigger');
            const panel = document.querySelector(`[data-dropdown-panel="${target}"]`);
            if (!panel) return;
            const willOpen = panel.classList.contains('hidden');
            closeDropdowns();
            if (willOpen) panel.classList.remove('hidden');
        });
    });
    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-dropdown-panel]')) closeDropdowns();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeDropdowns();
            toggleMobile(false);
        }
    });

    // 5. Vuexy Indigo Banner slides
    document.querySelectorAll('[data-banner-carousel]').forEach((banner) => {
        const slides = banner.querySelectorAll('[data-banner-slide]');
        const dots = banner.querySelectorAll('[data-banner-dot]');
        let current = 0;

        const showSlide = (idx) => {
            current = idx;
            slides.forEach((s, i) => s.classList.toggle('hidden', i !== idx));
            dots.forEach((d, i) => {
                d.classList.toggle('bg-white', i === idx);
                d.classList.toggle('w-6', i === idx);
                d.classList.toggle('bg-white/40', i !== idx);
                d.classList.toggle('w-2', i !== idx);
            });
        };

        dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));
        if (slides.length > 1) {
            setInterval(() => showSlide((current + 1) % slides.length), 6500);
        }
    });

    // 6. Login password toggle & quick-fill role buttons
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.getAttribute('data-password-toggle'));
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
    document.querySelectorAll('[data-demo-email]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const emailEl = document.getElementById('email');
            const passEl = document.getElementById('password');
            if (emailEl) emailEl.value = btn.getAttribute('data-demo-email');
            if (passEl) passEl.value = btn.getAttribute('data-demo-pass');
        });
    });

    // 7. Allocation node helper (auto-cap GPU input)
    const nodeSelect = document.querySelector('[data-alloc-node-select]');
    const gpuInput = document.querySelector('[data-alloc-gpu-input]');
    const gpuHint = document.querySelector('[data-alloc-gpu-hint]');
    if (nodeSelect && gpuInput) {
        const updateCap = () => {
            const opt = nodeSelect.options[nodeSelect.selectedIndex];
            const avail = Number(opt?.getAttribute('data-available') || 1);
            gpuInput.max = String(Math.max(1, avail));
            if (Number(gpuInput.value) > avail) gpuInput.value = String(avail);
            if (gpuHint) gpuHint.textContent = `Available on selected node: ${avail} GPU(s)`;
        };
        nodeSelect.addEventListener('change', updateCap);
        updateCap();
    }

    // 8. Render ApexCharts
    renderCharts();
});
