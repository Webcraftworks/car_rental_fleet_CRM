@extends('layouts.app')

@section('title', 'Dashboard | Car Rental & Fleet CRM')

@section('content')

<div class="container-fluid">

    <div class="crm-dashboard-header crm-animate-fade-up d-flex align-items-center justify-content-between flex-wrap gap-3">

        <div>
            <h4 class="crm-page-title">
                Dashboard
            </h4>

            <p class="crm-page-subtitle">
                Welcome back, {{ auth()->user()->name }}.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <label for="dashboardPeriod" class="crm-page-subtitle mb-0">
                Range
            </label>

            <select
                id="dashboardPeriod"
                class="form-select crm-form-control"
                style="width: 170px;"
            >
                <option value="7d">Last 7 days</option>
                <option value="30d" selected>Last 30 days</option>
                <option value="month">This month</option>
                <option value="quarter">This quarter</option>
                <option value="year">This year</option>
            </select>
        </div>
    </div>

    <div class="row g-4 crm-stagger">

        @php
            $metrics = [
                ['key' => 'total_fleet', 'label' => 'Total Fleet', 'icon' => 'bi-car-front-fill', 'footer' => 'Fleet vehicles'],
                ['key' => 'available_vehicles', 'label' => 'Available Vehicles', 'icon' => 'bi-check-circle-fill', 'footer' => 'Ready for rental'],
                ['key' => 'reserved_vehicles', 'label' => 'Reserved Vehicles', 'icon' => 'bi-calendar-event-fill', 'footer' => 'Booked vehicles'],
                ['key' => 'rented_vehicles', 'label' => 'Rented Vehicles', 'icon' => 'bi-key-fill', 'footer' => 'Active rentals'],
                ['key' => 'maintenance_vehicles', 'label' => 'Maintenance Vehicles', 'icon' => 'bi-tools', 'footer' => 'Workshop queue'],
                ['key' => 'total_owners', 'label' => 'Total Owners', 'icon' => 'bi-person-badge-fill', 'footer' => 'Registered owners'],
                ['key' => 'active_agreements', 'label' => 'Active Agreements', 'icon' => 'bi-file-earmark-text-fill', 'footer' => 'In-force contracts'],
                ['key' => 'agreement_expiry', 'label' => 'Agreement Expiry', 'icon' => 'bi-alarm-fill', 'footer' => 'Due in 30 days'],
                ['key' => 'total_customers', 'label' => 'Total Customers', 'icon' => 'bi-people-fill', 'footer' => 'Registered customers'],
                ['key' => 'active_rentals', 'label' => 'Active Rentals', 'icon' => 'bi-clipboard-check-fill', 'footer' => 'Currently active'],
                ['key' => 'today_pickup', 'label' => 'Today\'s Pickup', 'icon' => 'bi-arrow-up-right-circle-fill', 'footer' => 'Scheduled today'],
                ['key' => 'today_return', 'label' => 'Today\'s Return', 'icon' => 'bi-arrow-down-left-circle-fill', 'footer' => 'Expected today'],
                ['key' => 'pending_customer_payments', 'label' => 'Pending Customer Payments', 'icon' => 'bi-cash-stack', 'footer' => 'Awaiting collection'],
                ['key' => 'owner_payout_due', 'label' => 'Owner Payout Due', 'icon' => 'bi-wallet2', 'footer' => 'Pending payout'],
                ['key' => 'revenue', 'label' => 'Revenue', 'icon' => 'bi-wallet-fill', 'footer' => 'Collected income'],
                ['key' => 'expenses', 'label' => 'Expenses', 'icon' => 'bi-credit-card-fill', 'footer' => 'Operational costs'],
                ['key' => 'estimated_profit', 'label' => 'Estimated Profit', 'icon' => 'bi-graph-up-arrow', 'footer' => 'Net margin'],
            ];
        @endphp

        @foreach ($metrics as $metric)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="crm-dashboard-card crm-hover-lift">
                    <div class="crm-dashboard-card-top">
                        <div>
                            <div class="crm-dashboard-label">
                                {{ $metric['label'] }}
                            </div>

                            <div class="crm-dashboard-value" data-kpi="{{ $metric['key'] }}">
                                —
                            </div>
                        </div>

                        <div class="crm-dashboard-icon">
                            <i class="bi {{ $metric['icon'] }}"></i>
                        </div>
                    </div>

                    <div class="crm-dashboard-card-footer">
                        {{ $metric['footer'] }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mt-1">
        <div class="col-12 col-xl-8">
            <div class="crm-dashboard-card crm-animate-fade-up">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="mb-0 fw-bold">Revenue by period</h5>
                    <span class="text-muted small">Live</span>
                </div>

                <div style="height: 320px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="crm-dashboard-card crm-animate-fade-up">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="mb-0 fw-bold">Fleet utilization</h5>
                    <span class="text-muted small">Status</span>
                </div>

                <div style="height: 320px;">
                    <canvas id="utilizationChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-12 col-xl-6">
            <div class="crm-dashboard-card crm-animate-fade-up">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="mb-0 fw-bold">Top earning vehicles</h5>
                </div>

                <div id="topVehiclesList" class="mt-2"></div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="crm-dashboard-card crm-animate-fade-up">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="mb-0 fw-bold">Owner-wise fleet & payout</h5>
                </div>

                <div id="ownerSummaryList" class="mt-2"></div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-12 col-xl-6">
            <div class="crm-dashboard-card crm-animate-fade-up">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="mb-0 fw-bold">Upcoming returns</h5>
                </div>

                <div id="upcomingReturnsList" class="mt-2"></div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="crm-dashboard-card crm-animate-fade-up">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="mb-0 fw-bold">Upcoming expiries</h5>
                </div>

                <div id="upcomingExpiryList" class="mt-2"></div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dashboardPeriod = document.getElementById('dashboardPeriod');
        const revenueChartCanvas = document.getElementById('revenueChart');
        const utilizationChartCanvas = document.getElementById('utilizationChart');

        const currencyFormatter = new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
            maximumFractionDigits: 0
        });

        const numberFormatter = new Intl.NumberFormat('en-US');

        const chartInstances = {
            revenue: null,
            utilization: null
        };

        function escapeHtml(value) {
            return $('<div>').text(value ?? '').html();
        }

        function showToast(message, type = 'success') {
            const icon = {
                success: 'bi-check-circle',
                danger: 'bi-x-circle',
                warning: 'bi-exclamation-triangle',
                info: 'bi-info-circle'
            };

            let container = $('#crmToastContainer');

            if (!container.length) {
                $('body').append('<div id="crmToastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>');
                container = $('#crmToastContainer');
            }

            const toast = $(`
                <div class="toast align-items-center border-0" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="bi ${icon[type] || icon.info} me-2"></i>
                            ${escapeHtml(message)}
                        </div>
                        <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            `);

            container.append(toast);

            const bootstrapToast = new bootstrap.Toast(toast[0], { delay: 3500 });
            bootstrapToast.show();

            toast.on('hidden.bs.toast', function () {
                $(this).remove();
            });
        }

        function formatMetricValue(key, value) {
            const numeric = Number(value || 0);

            if (['revenue', 'expenses', 'estimated_profit'].includes(key)) {
                return currencyFormatter.format(numeric);
            }

            return numberFormatter.format(numeric);
        }

        function renderKpis(kpis) {
            document.querySelectorAll('[data-kpi]').forEach(function (element) {
                const key = element.dataset.kpi;
                const value = kpis[key] ?? 0;
                element.textContent = formatMetricValue(key, value);
            });
        }

        function renderList(listId, items, emptyText, valueFormatter) {
            const listElement = document.getElementById(listId);
            if (!listElement) {
                return;
            }

            if (!Array.isArray(items) || items.length === 0) {
                listElement.innerHTML = '<div class="text-muted small py-3">' + emptyText + '</div>';
                return;
            }

            listElement.innerHTML = items.map(function (item) {
                const label = item.label || 'Record';
                const value = valueFormatter ? valueFormatter(item) : item.value || item.secondary || '';
                const secondary = item.secondary ? '<div class="text-muted small">' + escapeHtml(item.secondary) + '</div>' : '';
                const meta = item.date ? '<div class="text-muted small">' + escapeHtml(item.date) + '</div>' : '';

                return `
                    <div class="d-flex align-items-center justify-content-between gap-3 py-2 border-bottom">
                        <div>
                            <div class="fw-semibold">${escapeHtml(label)}</div>
                            ${meta}
                            ${secondary}
                        </div>
                        <div class="text-end fw-semibold text-primary">${escapeHtml(value)}</div>
                    </div>
                `;
            }).join('');
        }

        function renderRevenueChart(series) {
            if (!revenueChartCanvas) {
                return;
            }

            const labels = Array.isArray(series?.labels) ? series.labels : [];
            const values = Array.isArray(series?.values) ? series.values : [];

            if (chartInstances.revenue) {
                chartInstances.revenue.destroy();
            }

            chartInstances.revenue = new Chart(revenueChartCanvas, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Revenue',
                        data: values,
                        borderColor: '#800020',
                        backgroundColor: 'rgba(128, 0, 32, 0.14)',
                        borderWidth: 3,
                        pointRadius: 4,
                        pointBackgroundColor: '#800020',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            ticks: {
                                callback: function (value) {
                                    return '$' + new Intl.NumberFormat('en-US', { notation: 'compact', maximumFractionDigits: 1 }).format(value);
                                }
                            }
                        }
                    }
                }
            });
        }

        function renderUtilizationChart(utilization) {
            if (!utilizationChartCanvas) {
                return;
            }

            const labels = Array.isArray(utilization?.labels) ? utilization.labels : [];
            const values = Array.isArray(utilization?.values) ? utilization.values : [];

            if (chartInstances.utilization) {
                chartInstances.utilization.destroy();
            }

            chartInstances.utilization = new Chart(utilizationChartCanvas, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: ['#198754', '#6f42c1', '#800020', '#d39e00'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        function renderDashboard(payload) {
            if (!payload || !payload.success) {
                showToast('Unable to load dashboard analytics.', 'danger');
                return;
            }

            renderKpis(payload.kpis || {});
            renderRevenueChart(payload.charts?.revenue_by_period || { labels: [], values: [] });
            renderUtilizationChart(payload.charts?.fleet_utilization || { labels: [], values: [] });

            renderList('topVehiclesList', payload.charts?.top_vehicles || [], 'No vehicle earnings available.', function (item) {
                return currencyFormatter.format(Number(item.value || 0));
            });

            renderList('ownerSummaryList', payload.charts?.owner_summary || [], 'No owner summary available.', function (item) {
                return item.value ? String(item.value) + ' vehicles' : '0 vehicles';
            });

            renderList('upcomingReturnsList', payload.tables?.upcoming_returns || [], 'No upcoming returns.', function (item) {
                return item.date || '';
            });

            renderList('upcomingExpiryList', payload.tables?.expiries || [], 'No upcoming expiries.', function (item) {
                return item.date || '';
            });
        }

        function loadAnalytics() {
            const period = dashboardPeriod.value;

            CRM.ajax.get('{{ route('dashboard.analytics') }}', { period: period })
                .done(function (response) {
                    renderDashboard(response);
                })
                .fail(function (xhr) {
                    showToast(xhr.responseJSON?.message || 'Unable to load dashboard analytics.', 'danger');
                });
        }

        dashboardPeriod.addEventListener('change', loadAnalytics);

        loadAnalytics();
    });
</script>
@endpush

@endsection
