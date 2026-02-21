<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title }}</title>

  {{-- Styles --}}
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    .header {
      text-align: center;
      font-size: 16px;
      font-weight: bold;
      line-height: 0.7;
    }

    table { 
      width: 100%; border-collapse: collapse; 
      margin-top: 20px; 
    }

    th {
      border: 1px solid black;
      text-align: center;
      vertical-align: middle;
    }

    td { 
      border: 1px solid black; 
      padding: 5px; 
      text-align: left; 
    }
    
    td p {
      text-align: center;
    }

    .signature-block {
        width: 250px;              
        margin-left: auto;         
        text-align: center;
        margin-top: 50px;
        padding-bottom: 0px;
        font-size: 14px;
    }

    .signature-block p {
      margin: 2px 0;
    }
    .signature-block .signature-space {
        margin-top: 60px; /* Jarak antara "Petugas" dan nama */
    }
  </style>
</head>

<body>

  @yield('contents')
  
</body>

</html>