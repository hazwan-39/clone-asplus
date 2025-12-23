<div class="text-center">
    <div class="lg:mx-auto lg:max-w-6xl" wire:init="loadPosts">
        <div class="text-emerald-700">
            <svg class="animate-spin mr-3 h-8 w-8 text-secondary" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24" wire:loading>
                <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                </circle>
                <path class="opacity-70" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
        </div>

        <div class="wire:loading.remove">
            <div class="border bg-white shadow-lg rounded-lg">
                <div id="chart" class="py-2"></div>
            </div>
        </div>
    </div>
</div>



@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        var chart1;

        document.addEventListener('livewire:load', function() {
            var options = {
                series: [],
                chart: {
                    height: 350,
                    // width: '95%',
                    type: 'area',
                    toolbar: {
                        show: false
                    }
                },
                dataLabels: {
                    enabled: true
                },
                stroke: {
                    curve: 'smooth'
                },
                xaxis: {
                    categories: ['January', 'Febuary', 'March', 'April', 'May', 'June', 'July', 'August',
                        'September', 'October', 'November', 'Disember'
                    ] // Assuming you'll populate this dynamically
                },
                yaxis: {
                    // tickAmount: 5,
                    labels: {
                        formatter: function (value) {
                            if (value >= 1e12) {
                                return (value / 1e12).toFixed(1) + 'T'; // Trillions
                            } else if (value >= 1e9) {
                                return (value / 1e9).toFixed(1) + 'B'; // Billions
                            } else if (value >= 1e6) {
                                return (value / 1e6).toFixed(1) + 'M'; // Millions
                            } else if (value >= 1e3) {
                                return (value / 1e3).toFixed(1) + 'K'; // Thousands
                            } else {
                                return value.toFixed(2); // Less than thousands
                            }
                        }
                    }
                },
                tooltip: {
                    x: {
                        format: 'dd/MM/yy HH:mm'
                    },
                    y: {
                        formatter: function (value) {
                            return value.toFixed(2);
                        }
                    }
                },
                title: {
                    text: 'Income Statement',
                    align: 'left',
                    style: {
                        fontSize: '12px',
                    },
                },
                colors: ['#FF0000', '#2E93fA'],
                noData: {
                    text: 'No Data Available'
                },
            };

            // Initialize the chart with options
            chart1 = new ApexCharts(document.querySelector("#chart"), options);
            chart1.render();
        });

        window.addEventListener('updateGraphDashboard', event => {
            // Retrieve total_expenses and total_incomes from the event detail
            var total_expenses = @this.total_expenses;
            var total_incomes = @this.total_incomes;
            var total_month = @this.total_month;

            // Update the series data in the chart options
            chart1.updateOptions({
                series: [{
                        name: 'Expense',
                        data: total_expenses
                    },
                    {
                        name: 'Income',
                        data: total_incomes
                    }
                ],
                xaxis: {
                    categories: total_month // Update xaxis categories with the new months
                }
            });
        });
    </script>
@endpush
