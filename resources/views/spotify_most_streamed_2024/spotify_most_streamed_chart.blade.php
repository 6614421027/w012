@extends('layouts.app')

@section('content')
    <div class="container mx-auto">
        <h1>spotify_most_streamed_2024</h1>
        <canvas id="myChart" height="200px"></canvas>    
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
 
<script type="text/javascript">
 
    var labels =  {{ Js::from($labels) }};
    var datas =  {{ Js::from($data) }};
 
    const data = {
        labels: labels,
        datasets: [{
            label: 'My First dataset',
            backgroundColor: [
                'rgba(255, 99, 132, 0.4)',
                'rgba(255, 159, 64, 0.4)',
                'rgba(255, 205, 86, 0.4)',
                'rgba(75, 192, 192, 0.4)',
                'rgba(54, 162, 235, 0.4)',
            ],


            borderColor: 'rgb(255, 99, 132)',
            data: datas,
        }]
    };
 
    const config = {
        type: 'bar',
        data: data,
        options: {}
    };
 
    const myChart = new Chart(
        document.getElementById('myChart'),
        config
    );
 
</script>


@endsection
