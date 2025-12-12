





@extends('Admin.AdminLayout')

@section('title', 'نمایش چارت ها')
@section('header', 'نمایش چارت ها')

@section('content')
    <main class="min-h-screen p-6">

        <div class="max-w-7xl mx-auto">

            {{-- عنوان صفحه --}}
            <div class="mb-8">
                <h1 class="text-2xl font-bold flex items-center gap-2">📈 گزارش آماری</h1>
                <p class="text-stone-500 mt-1">مرور عملکرد کلی سایت و کاربران</p>
            </div>

            {{-- نمودار فروش --}}
            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <h2 class="text-lg font-semibold text-stone-700 mb-4">💰 فروش هفتگی</h2>
                <canvas id="salesChart" class="w-full h-72"></canvas>
            </div>

            {{-- نمودار کاربران --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-lg font-semibold text-stone-700 mb-4">👥 کاربران جدید ماهانه</h2>
                <canvas id="usersChart" class="w-full h-72"></canvas>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const userLabels = @json($userLabels);
            const userData = @json($userData);

            new Chart(document.getElementById('usersChart'), {
                type: 'line',
                data: {
                    labels: userLabels,
                    datasets: [{
                        label: 'کاربران جدید',
                        data: userData,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59,130,246,0.2)',
                        tension: 0.3,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#2563eb'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    },
                    plugins: {
                        legend: { labels: { font: { family: 'YekanBakh' } } }
                    }
                }
            });
        });
    </script>



    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const salesLabels = @json($salesLabels);
            const salesData = @json($salesData);
            const userLabels = @json($userLabels);
            const userData = @json($userData);

            // 💰 چارت فروش
            new Chart(document.getElementById('salesChart'), {
                type: 'line',
                data: {
                    labels: salesLabels,
                    datasets: [{
                        label: 'مجموع فروش (تومان)',
                        data: salesData,
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22,163,74,0.2)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#16a34a'
                    }]
                },
                options: {
                    responsive: true,
                    scales: { y: { beginAtZero: true } },
                    plugins: {
                        legend: { labels: { font: { family: 'YekanBakh' } } }
                    }
                }
            });


        });
    </script>
@endsection
