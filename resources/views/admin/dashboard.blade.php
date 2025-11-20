@extends('templates.app')

@section('content')
    <div class="container mt-5">
        <h5>grafik pembelian tiket</h5>
        <div class="row">
            <div class="col-6">
                <canvas id="chartbar"></canvas>
            </div>
            <div class="col-6">
                h
                <canvas id="chartbarpie"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        let labelChartBar = null;
        let dataChartBar = null;
        let dataChartPie = null;
        $(() => {
            $.ajax({
                url: "{{ route('admin.tickets.chart') }}",
                method: "GET",
                success: (response) => {
                    labelChartBar = response.labels;
                    dataChartBar = response.data;
                    showChart();
                },
                error: (err) => {
                    alert('Terjadi Error');
                }
            })
            $.ajax({
                url: "{{ route('admin.movies.chart') }}",
                method: "GET",
                success: (response) => {
                    dataChartPie = response.data;
                    showChartPie();
                },
                error: (err) => {
                    window.alert('Terjadi Error');
                }
            })
        });

        function showChart() {
            const ctx = document.getElementById('chartbar');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labelChartBar,
                    datasets: [{
                        label: 'Pembelian Tiket bulan ini',
                        data: dataChartBar,
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        function showChartPie() {
            const ctx2 = document.getElementById('chartbarpie');

            new Chart(ctx2, {
                type: 'pie',
                data: {
                    labels: ['film aktif', 'film non-aktif'],
                    datasets: [{
                        label: 'My First Dataset',
                        data: dataChartPie,
                        backgroundColor: [
                            'rgb(255, 99, 132)',
                            'rgb(54, 162, 235)',
                        ],
                        hoverOffset: 4
                    }]
                },
            });
        }
    </script>
@endpush
