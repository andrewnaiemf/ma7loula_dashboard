<template>
    <div class="p-6 space-y-6">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div v-for="(stat, index) in stats" :key="index"
                 class="bg-white rounded-lg shadow p-4">
                <h3 class="text-gray-500 text-sm">{{ stat.title }}</h3>
                <p class="text-2xl font-semibold">{{ stat.value }}</p>
                <p class="text-sm" :class="stat.trend >= 0 ? 'text-green-500' : 'text-red-500'">
                    {{ stat.trend }}% vs last month
                </p>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Orders by Type -->
            <div class="bg-white rounded-lg shadow p-4 h-[400px]">
                <h3 class="text-lg font-semibold mb-4">Orders by Type</h3>
                <div class="relative h-[320px]">
                    <Pie
                        :data="ordersByTypeChart"
                        :options="pieOptions"
                    />
                </div>
            </div>

            <!-- Monthly Revenue -->
            <div class="bg-white rounded-lg shadow p-4 h-[400px]">
                <h3 class="text-lg font-semibold mb-4">Monthly Revenue</h3>
                <div class="relative h-[320px]">
                    <Line
                        :data="revenueChart"
                        :options="lineOptions"
                    />
                </div>
            </div>

            <!-- Orders Status -->
            <div class="bg-white rounded-lg shadow p-4 h-[400px]">
                <h3 class="text-lg font-semibold mb-4">Order Status Distribution</h3>
                <div class="relative h-[320px]">
                    <Bar
                        :data="orderStatusChart"
                        :options="barOptions"
                    />
                </div>
            </div>

            <!-- Vendor Performance -->
            <div class="bg-white rounded-lg shadow p-4 h-[400px]">
                <h3 class="text-lg font-semibold mb-4">Top Vendors</h3>
                <div class="relative h-[320px]">
                    <Bar
                        :data="vendorChart"
                        :options="barOptions"
                    />
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { defineComponent } from 'vue'
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    BarElement,
    ArcElement,
    Title,
    Tooltip,
    Legend
} from 'chart.js'
import { Line, Bar, Pie } from 'vue-chartjs'

ChartJS.register(
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    BarElement,
    ArcElement,
    Title,
    Tooltip,
    Legend
)

export default defineComponent({
    name: 'DashboardCharts',
    components: { Line, Bar, Pie },
    props: {
        ordersByType: {
            type: Array,
            required: true
        },
        ordersByStatus: {
            type: Array,
            required: true
        },
        monthlyRevenue: {
            type: Array,
            required: true
        },
        vendorPerformance: {
            type: Array,
            required: true
        }
    },
    data() {
        return {
            stats: [
                {
                    title: 'Total Orders',
                    value: this.calculateTotalOrders(),
                    trend: 12
                },
                {
                    title: 'Total Revenue',
                    value: this.calculateTotalRevenue(),
                    trend: 8
                },
                {
                    title: 'Active Vendors',
                    value: this.vendorPerformance.length,
                    trend: 5
                },
                {
                    title: 'Average Order Value',
                    value: this.calculateAverageOrderValue(),
                    trend: -3
                }
            ],
            lineOptions: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            },
            barOptions: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            },
            pieOptions: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        }
    },
    computed: {
        ordersByTypeChart() {
            return {
                labels: this.ordersByType.map(item => this.formatOrderType(item.type)),
                datasets: [{
                    data: this.ordersByType.map(item => item.count),
                    backgroundColor: [
                        '#3b82f6',
                        '#10b981',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6'
                    ]
                }]
            }
        },
        revenueChart() {
            return {
                labels: this.monthlyRevenue.map(item => this.formatMonth(item.month)),
                datasets: [{
                    label: 'Revenue',
                    data: this.monthlyRevenue.map(item => item.revenue),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            }
        },
        orderStatusChart() {
            return {
                labels: this.ordersByStatus.map(item => this.formatStatus(item.status)),
                datasets: [{
                    label: 'Orders',
                    data: this.ordersByStatus.map(item => item.count),
                    backgroundColor: '#10b981'
                }]
            }
        },
        vendorChart() {
            return {
                labels: this.vendorPerformance.map(item => item.name),
                datasets: [
                    {
                        label: 'Orders',
                        data: this.vendorPerformance.map(item => item.orders_count),
                        backgroundColor: '#3b82f6'
                    },
                    {
                        label: 'Rating',
                        data: this.vendorPerformance.map(item => item.rating),
                        backgroundColor: '#f59e0b'
                    }
                ]
            }
        }
    },
    methods: {
        formatOrderType(type) {
            const types = {
                'tire': 'Tires',
                'battery': 'Batteries',
                'car-parts': 'Car Parts',
                'winch': 'Winch',
                'emergency': 'Emergency'
            }
            return types[type] || type
        },
        formatStatus(status) {
            return status.charAt(0).toUpperCase() + status.slice(1)
        },
        formatMonth(month) {
            return new Date(month).toLocaleDateString('ar-EG', { month: 'short', year: 'numeric' })
        },
        calculateTotalOrders() {
            return this.ordersByType.reduce((sum, item) => sum + item.count, 0)
        },
        calculateTotalRevenue() {
            return this.monthlyRevenue.reduce((sum, item) => sum + parseFloat(item.revenue), 0)
                .toLocaleString('en-US', { style: 'currency', currency: 'EGP' })
        },
        calculateAverageOrderValue() {
            const totalRevenue = this.monthlyRevenue.reduce((sum, item) => sum + parseFloat(item.revenue), 0)
            const totalOrders = this.calculateTotalOrders()
            return totalOrders > 0
                ? (totalRevenue / totalOrders).toLocaleString('en-US', { style: 'currency', currency: 'EGP' })
                : '$0.00'
        }
    }
})
</script>

<style scoped>
.chart-container {
    position: relative;
    width: 100%;
    height: 100%;
}
</style>
