<x-layout.admin>
    <!-- Header Section -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Dashboard</h1>
        </div>
        <div class="flex items-center gap-2 text-sm font-bold bg-white px-4 py-2.5 rounded shadow-sm border border-gray-100">
            <i class="ph ph-calendar-blank text-lg"></i>
            {{ now()->startOfMonth()->format('M d, Y') }} - {{ now()->format('M d, Y') }}
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Total Revenue -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <div class="text-[15px] font-extrabold text-gray-900">Total Revenue</div>
                <button class="text-gray-400 hover:text-gray-600"><i class="ph ph-dots-three-vertical text-xl font-bold"></i></button>
            </div>
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-[#C60632] text-white rounded-full flex items-center justify-center text-2xl shadow-sm">
                        <i class="ph ph-currency-circle-dollar"></i>
                    </div>
                    <div class="text-2xl font-extrabold text-gray-900">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm font-extrabold text-{{ $revenuePercentage >= 0 ? 'gray-900' : 'red-500' }} flex items-center justify-end gap-1">
                        <i class="ph ph-arrow-{{ $revenuePercentage >= 0 ? 'up' : 'down' }} text-sm font-bold"></i> {{ abs($revenuePercentage) }}%
                    </div>
                    <div class="text-[11px] font-semibold text-gray-500 mt-1">Compared to {{ $lastMonthName }}</div>
                </div>
            </div>
        </div>

        <!-- Total Orders (Count) -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <div class="text-[15px] font-extrabold text-gray-900">Total Orders</div>
                <button class="text-gray-400 hover:text-gray-600"><i class="ph ph-dots-three-vertical text-xl font-bold"></i></button>
            </div>
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-[#C60632] text-white rounded-full flex items-center justify-center text-2xl shadow-sm">
                        <i class="ph ph-shopping-bag"></i>
                    </div>
                    <div class="text-2xl font-extrabold text-gray-900">{{ number_format($totalOrdersCount, 0, ',', '.') }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm font-extrabold text-{{ $ordersPercentage >= 0 ? 'gray-900' : 'red-500' }} flex items-center justify-end gap-1">
                        <i class="ph ph-arrow-{{ $ordersPercentage >= 0 ? 'up' : 'down' }} text-sm font-bold"></i> {{ abs($ordersPercentage) }}%
                    </div>
                    <div class="text-[11px] font-semibold text-gray-500 mt-1">Compared to {{ $lastMonthName }}</div>
                </div>
            </div>
        </div>

        <!-- Average Order Value -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <div class="text-[15px] font-extrabold text-gray-900">Avg Order Value</div>
                <button class="text-gray-400 hover:text-gray-600"><i class="ph ph-dots-three-vertical text-xl font-bold"></i></button>
            </div>
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-[#C60632] text-white rounded-full flex items-center justify-center text-2xl shadow-sm">
                        <i class="ph ph-chart-line-up"></i>
                    </div>
                    <div class="text-2xl font-extrabold text-gray-900">Rp{{ number_format($averageOrderValue, 0, ',', '.') }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm font-extrabold text-{{ $aovPercentage >= 0 ? 'gray-900' : 'red-500' }} flex items-center justify-end gap-1">
                        <i class="ph ph-arrow-{{ $aovPercentage >= 0 ? 'up' : 'down' }} text-sm font-bold"></i> {{ abs($aovPercentage) }}%
                    </div>
                    <div class="text-[11px] font-semibold text-gray-500 mt-1">Compared to {{ $lastMonthName }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Sale Graph -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 lg:col-span-2">
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-[17px] font-extrabold text-gray-900">Sale Graph</h2>
                <div class="flex gap-3">
                    <button id="btn-weekly" onclick="updateChart('weekly')" class="px-5 py-1.5 text-xs font-bold text-[#C60632] border border-[#C60632] rounded-full uppercase tracking-wider hover:bg-red-50 transition">Weekly</button>
                    <button id="btn-monthly" onclick="updateChart('monthly')" class="px-5 py-1.5 text-xs font-bold text-white bg-[#C60632] rounded-full uppercase tracking-wider shadow-sm">Monthly</button>
                    <button id="btn-yearly" onclick="updateChart('yearly')" class="px-5 py-1.5 text-xs font-bold text-[#C60632] border border-[#C60632] rounded-full uppercase tracking-wider hover:bg-red-50 transition">Yearly</button>
                </div>
            </div>
            <div class="h-64 relative mt-4">
                <canvas id="saleChart"></canvas>
            </div>
        </div>

        <!-- Best Sellers -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex flex-col">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-[17px] font-extrabold text-gray-900">Best Sellers</h2>
                <button class="text-gray-400 hover:text-gray-600"><i class="ph ph-dots-three-vertical text-xl font-bold"></i></button>
            </div>
            
            <div class="space-y-6 flex-grow">
                @forelse($bestSellers ?? [] as $product)
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center p-2 flex-shrink-0">
                        <img src="{{ asset('images/product/' . ($product->image ?? '1.png')) }}" alt="{{ $product->name }}" class="w-full h-full object-contain" onerror="this.src='{{ asset('images/product/1.png') }}'">
                    </div>
                    <div class="flex-grow">
                        <div class="text-[13px] font-extrabold text-gray-900 leading-tight mb-1">{{ $product->name }}</div>
                        <div class="text-[11px] font-semibold text-gray-500">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-[13px] font-extrabold text-gray-900 leading-tight mb-1">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                        <div class="text-[11px] font-semibold text-gray-500">{{ $product->sales_count ?? 0 }} sales</div>
                    </div>
                </div>
                @empty
                <!-- Mock Data if none passed -->
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-[17px] font-extrabold text-gray-900">Recent Orders</h2>
            <button class="text-gray-400 hover:text-gray-600"><i class="ph ph-dots-three-vertical text-xl font-bold"></i></button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-gray-500 border-b-2 border-gray-100">
                    <tr>
                        <th class="pb-4 px-2 font-bold text-[13px]">Product</th>
                        <th class="pb-4 px-2 font-bold text-[13px]">Order ID</th>
                        <th class="pb-4 px-2 font-bold text-[13px]">Date</th>
                        <th class="pb-4 px-2 font-bold text-[13px]">Customer Name</th>
                        <th class="pb-4 px-2 font-bold text-[13px] text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentOrders ?? [] as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">{{ $order->items->first()?->product->name ?? 'Product Name' }}</td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">{{ $order->created_at->format('M jS, Y') }}</td>
                            <td class="py-5 px-2 flex items-center gap-3">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-sm font-bold text-gray-600 uppercase shadow-sm">
                                    {{ substr($order->user->name ?? 'C', 0, 1) }}
                                </div>
                                <span class="font-extrabold text-gray-900 text-[13px]">{{ $order->user->name ?? 'Customer' }}</span>
                            </td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px] text-right">Rp{{ number_format($order->total, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <!-- Mock Data -->
                        @foreach([
                            ['product' => 'Adidas Ultra boost', 'id' => '25426', 'date' => 'Jan 8th,2022', 'name' => 'Leo Gouse', 'status' => 'Delivered', 'amount' => 'Rp2.000.000'],
                            ['product' => 'Adidas Ultra boost', 'id' => '25425', 'date' => 'Jan 7th,2022', 'name' => 'Jaxson Korsgaard', 'status' => 'Canceled', 'amount' => 'Rp2.000.000', 'color' => 'bg-yellow-500'],
                            ['product' => 'Adidas Ultra boost', 'id' => '25424', 'date' => 'Jan 6th,2022', 'name' => 'Talan Botosh', 'status' => 'Delivered', 'amount' => 'Rp2.000.000'],
                            ['product' => 'Adidas Ultra boost', 'id' => '25423', 'date' => 'Jan 5th,2022', 'name' => 'Ryan Philips', 'status' => 'Canceled', 'amount' => 'Rp2.000.000', 'color' => 'bg-yellow-500'],
                            ['product' => 'Adidas Ultra boost', 'id' => '25422', 'date' => 'Jan 4th,2022', 'name' => 'Emerson Baptista', 'status' => 'Delivered', 'amount' => 'Rp2.000.000'],
                        ] as $mock)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">{{ $mock['product'] }}</td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">#{{ $mock['id'] }}</td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px]">{{ $mock['date'] }}</td>
                            <td class="py-5 px-2 flex items-center gap-3">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-sm font-bold text-gray-600 uppercase shadow-sm">
                                    {{ substr($mock['name'], 0, 1) }}
                                </div>
                                <span class="font-extrabold text-gray-900 text-[13px]">{{ $mock['name'] }}</span>
                            </td>
                            <td class="py-5 px-2 font-extrabold text-gray-900 text-[13px] text-right">{{ $mock['amount'] }}</td>
                        </tr>
                        @endforeach
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart.js Initialization -->
    <script>
        let saleChartInstance = null;

        const chartDataSets = {
            weekly: { labels: {!! json_encode($weeklyLabels ?? []) !!}, data: {!! json_encode($weeklyData ?? []) !!} },
            monthly: { labels: {!! json_encode($monthlyLabels ?? []) !!}, data: {!! json_encode($monthlyData ?? []) !!} },
            yearly: { labels: {!! json_encode($yearlyLabels ?? []) !!}, data: {!! json_encode($yearlyData ?? []) !!} },
        };

        function updateChart(period) {
            const data = chartDataSets[period];
            
            ['weekly', 'monthly', 'yearly'].forEach(p => {
                const btn = document.getElementById('btn-' + p);
                if (p === period) {
                    btn.className = "px-5 py-1.5 text-xs font-bold text-white bg-[#C60632] rounded-full uppercase tracking-wider shadow-sm";
                } else {
                    btn.className = "px-5 py-1.5 text-xs font-bold text-[#C60632] border border-[#C60632] rounded-full uppercase tracking-wider hover:bg-red-50 transition";
                }
            });

            if (saleChartInstance) {
                saleChartInstance.data.labels = data.labels;
                saleChartInstance.data.datasets[0].data = data.data;
                saleChartInstance.update();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('saleChart').getContext('2d');
            
            // Create a gradient for the line
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(198, 6, 50, 0.2)');
            gradient.addColorStop(1, 'rgba(198, 6, 50, 0)');

            saleChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartDataSets.monthly.labels,
                    datasets: [{
                        label: 'Sales (Rp)',
                        data: chartDataSets.monthly.data,
                        borderColor: '#C60632',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: '#C60632',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#2B2B2B',
                            padding: 10,
                            titleFont: { size: 13, family: 'Poppins' },
                            bodyFont: { size: 13, family: 'Poppins' },
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    let value = context.parsed.y;
                                    return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            border: { display: false },
                            grid: {
                                color: '#f3f4f6',
                                drawTicks: false,
                            },
                            ticks: {
                                padding: 10,
                                font: { size: 11, family: 'Poppins', weight: 'bold' },
                                color: '#9ca3af',
                                callback: function(value) {
                                    if (value >= 1000000) {
                                        return 'Rp' + (value / 1000000) + 'M';
                                    } else if (value >= 1000) {
                                        return 'Rp' + (value / 1000) + 'K';
                                    }
                                    return 'Rp' + value;
                                }
                            }
                        },
                        x: {
                            border: { display: false },
                            grid: { display: false },
                            ticks: {
                                padding: 10,
                                font: { size: 12, family: 'Poppins', weight: 'bold' },
                                color: '#1f2937'
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-layout.admin>
