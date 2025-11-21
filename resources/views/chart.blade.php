<!-- resources/views/chart.blade.php -->
<div>
    <canvas id="myChart"></canvas>
</div>
<link rel="stylesheet" href="cssfile/admin-panel.css">
<script>
     @isset($chartData)
        var ctx = document.getElementById('myChart').getContext('2d');
        var chartData = @json($chartData); // Convert PHP array to JavaScript array

        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: Object.keys(chartData),
                datasets: [{
                    label: 'Count',
                    data: Object.values(chartData),
                    backgroundColor: 'rgba(255, 255, 255, 0.5)', // Orange color with some transparency
                    borderColor: 'rgba(0, 0, 0, 0.1)',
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
    @endisset
</script>
