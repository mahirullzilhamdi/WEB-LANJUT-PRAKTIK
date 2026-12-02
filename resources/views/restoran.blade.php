<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Restoran Rasa Nusantara</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #b5def5;
            margin: 0;
            padding: 40px;
        }

        .container {
            background-color: #e0f5ed;
            max-width: 750px;
            margin: 0 auto;
            padding: 50px;
            border-radius: 35px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #222;
            font-size: 32px;
            margin-bottom: 20px;
        }

        .tahun {
            font-size: 20px;
            color: #444;
            margin-bottom: 60px;
        }

        .daftar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        h2 {
            font-size: 22px;
            color: #333;
            margin-bottom: 25px;
        }

        .item {
            background-color: #e9f8f1;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            font-size: 16px;
            color: #333;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px;
            }

            .daftar {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- Menampilkan nama restoran -->
        <h1>{{ $nama }}</h1>

        <!-- Menampilkan tahun berdiri -->
        <p class="tahun">
            Tahun Berdiri: {{ $tahunBerdiri }}
        </p>

        <div class="daftar">

            <!-- Daftar Menu Makanan -->
            <div>
                <h2>Menu Makanan:</h2>

                <!-- Foreach pertama: Array String -->
                @foreach ($menuMakanan as $menu)
                    <div class="item">
                        {{ $menu }}
                    </div>
                @endforeach
            </div>

            <!-- Daftar Harga -->
            <div>
                <h2>Harga:</h2>

                <!-- Foreach kedua: Array Integer -->
                @foreach ($harga as $h)
                    <div class="item">
                        Rp {{ $h }}
                    </div>
                @endforeach
            </div>

        </div>

    </div>

</body>

</html>