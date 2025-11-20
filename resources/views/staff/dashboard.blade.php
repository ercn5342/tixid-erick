@extends('templates.app')

@section('content')
    <div class="container mt-5">
        <h5>grafik pembelian tiket</h5>
        <div class="row">
            <div class="col-6">
                <canvas id="chartBar"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        let tableChartBar = null;
        let dataChartBar = null;
        $(function(){
            $.ajax({
                url: "{{ route('admin.tickets.chart') }}",
                method: "GET",
                success: function(response) {
                    labelChartBar = response.labels;
                    dataChartBar = response.data;
                    showChart();
                },
                error: function(err) {
                    alert('Terjadi Error');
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
    </script>
@endpush
