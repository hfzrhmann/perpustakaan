var ctx = document.getElementById('myChart').getContext('2d');
var myChart = new Chart(ctx, {
  type: 'bar', // Jenis diagram (bar)
  data: {
    labels: ['Jumlah Buku', 'Yang Dipinjam Buku', 'Pengembalian Buku'], // Label untuk batang
    datasets: [{
      label: 'Data Buku',
      data: [50, 30, 40], // Data untuk batang
      backgroundColor: ['#33FF57', '#33FF57', '#33FF57'], // Warna batang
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