<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <style>
        /* Normal boyut */
        ul {
            list-style-type: none;
            margin: auto;
            padding: 0;
            overflow: hidden;
            display: flex;
            justify-content: center;
        }

        li {
            margin: 0;
        }

        li a {
            display: block;
            padding: 14px 16px;
            background-color: #8770d5;
            text-decoration: none;
            color: black;
            font-weight: bold;
            border-radius: 5px;
            border: 1px solid black;
            margin: 0;
        }

        li a:hover {
            background-color: #a192d5;
            color: white;
        }

        .aktif {
            background-color: #1A3680;
            color: white;
        }

        /* Küçük boyut */
        @media only screen and (max-width: 720px) {
            ul {
                display: flex;
                flex-wrap: wrap; /* Yeni satıra geçiş */
                justify-content: center; /* Ortala */
                padding: 0;
            }

            li {
                width: auto;
                margin-right: 1px;
            }

            li:first-child {
                margin-left: -1;
            }

            li:last-child {
                margin-right: 0;
            }

            /* li:nth-last-child(2) { display: none; } */

            li a:last-child {
                display: block; /* Alt alta sırala */
                text-align: center;
                padding: 5px;
                font-size: 8px;
                color: black;
                background-color: #8770d5;
                border-radius: 5px;
                border: 1px solid black;
            }

            li a:last-child:hover {
                background-color: #a192d5;
                color: white;
            }

            li a:last-child i {
                margin-right: 0;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="codes.php">Kodlar</a></li>
            <li><a href="paketler.php">Paketler</a></li>
            <li><a href="cekilis.php">Çekilis</a></li>
            <li><a href="yats.php">Yatırım Talepleri</a></li>
            <li><a href="ceks.php">Çekim Talepleri</a></li>
            <li><a href="packs.php">Paket Alanlar</a></li>
            <li><a href="user-ara.php">User Ara</a></li>
            <li><a href="logs.php">Logs</a></li>
            <li><a href="sett.php">Site Ayarları</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i></a></li>
        </ul>
    </div>
</body>