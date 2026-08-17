<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SwimGym - Vikend malih plivača</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            color: #183b50;
            background: #ffffff;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }


        /* =========================
           HERO
        ========================= */

        .hero {
            min-height: 650px;

            display: flex;
            align-items: center;
            justify-content: center;

            text-align: center;

            background: linear-gradient(135deg, #eaf8ff, #ffffff);

            padding: 70px 20px;
        }

        .hero-content {
            max-width: 800px;
        }

        .logo {
            font-size: 34px;
            font-weight: 800;

            color: #159bd3;

            margin-bottom: 30px;
        }

        .hero-badge {
            display: inline-block;

            background: #159bd3;
            color: white;

            padding: 10px 20px;

            border-radius: 50px;

            font-size: 14px;
            font-weight: 700;

            letter-spacing: 1px;

            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 52px;
            line-height: 1.1;

            max-width: 750px;

            margin: 0 auto 20px;
        }

        .hero-date {
            font-size: 26px;
            font-weight: 700;

            color: #159bd3;

            margin-bottom: 15px;
        }

        .hero-text {
            max-width: 600px;

            margin: 0 auto 30px;

            color: #61727c;

            font-size: 18px;
        }

        .hero-button {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            padding: 16px 35px;

            background: #159bd3;
            color: white;

            border-radius: 10px;

            font-size: 16px;
            font-weight: 700;

            transition: 0.2s;
        }

        .hero-button:hover {
            background: #0d83b5;
        }


        /* =========================
           SLIKA
        ========================= */

        .image-section {
            padding: 70px 0;
        }

        .main-image {
            width: 100%;

            border-radius: 20px;

            overflow: hidden;

            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .main-image img {
            display: block;

            width: 100%;
            height: 520px;

            object-fit: cover;
        }


        /* =========================
           SEKCIJE
        ========================= */

        .section {
            padding: 90px 0;
        }

        .section-light {
            background: #f5f9fc;
        }

        .section-heading {
            text-align: center;

            max-width: 700px;

            margin: 0 auto 50px;
        }

        .section-heading span {
            display: block;

            color: #159bd3;

            font-size: 13px;
            font-weight: 800;

            letter-spacing: 1.5px;

            margin-bottom: 10px;
        }

        .section-heading h2 {
            font-size: 38px;
            line-height: 1.2;

            margin-bottom: 15px;
        }

        .section-heading p {
            color: #687983;
        }


        /* =========================
           ŠTA DETE DOBIJA
        ========================= */

        .cards {
            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 20px;
        }

        .card {
            background: white;

            padding: 30px;

            border: 1px solid #e3ebef;

            border-radius: 16px;
        }

        .card-number {
            color: #159bd3;

            font-size: 14px;
            font-weight: 800;

            margin-bottom: 20px;
        }

        .card h3 {
            font-size: 20px;

            margin-bottom: 12px;
        }

        .card p {
            color: #687983;

            font-size: 15px;
        }


        /* =========================
           ZAŠTO MI
        ========================= */

        .benefits {
            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 20px;
        }

        .benefit {
            display: flex;

            gap: 18px;

            background: white;

            padding: 25px;

            border-radius: 15px;

            border: 1px solid #e3ebef;
        }

        .benefit-icon {
            min-width: 42px;
            height: 42px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #159bd3;

            color: white;

            font-weight: 800;
        }

        .benefit h3 {
            margin-bottom: 5px;
        }

        .benefit p {
            color: #687983;
        }


        /* =========================
           LOKACIJA
        ========================= */

        .location {
            display: grid;

            grid-template-columns: 1fr 1.5fr;

            gap: 25px;

            align-items: stretch;
        }

        .location-info {
            padding: 35px;

            background: #f5f9fc;

            border-radius: 16px;
        }

        .location-info h3 {
            font-size: 25px;

            margin-bottom: 15px;
        }

        .location-info p {
            color: #687983;

            margin-bottom: 5px;
        }

        .map-button {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            padding: 13px 20px;

            margin-top: 20px;

            background: #159bd3;

            color: white;

            border-radius: 10px;

            font-weight: 700;
        }

        .map-button:hover {
            background: #0d83b5;
        }

        .map-placeholder {
            min-height: 300px;

            background: #e8f3f8;

            border-radius: 16px;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-direction: column;

            color: #159bd3;

            text-align: center;
        }

        .map-placeholder span {
            font-size: 30px;

            font-weight: 800;
        }

        .map-placeholder p {
            color: #687983;
        }


        /* =========================
           TERMINI
        ========================= */

        .schedule {
            max-width: 800px;

            margin: 0 auto;

            background: white;

            border-radius: 16px;

            overflow: hidden;

            border: 1px solid #e1e9ed;
        }

        .schedule-row {
            display: grid;

            grid-template-columns: 1fr 1fr 1fr;

            padding: 18px 25px;

            border-bottom: 1px solid #e8eef1;
        }

        .schedule-row:last-child {
            border-bottom: none;
        }

        .schedule-header {
            background: #159bd3;

            color: white;

            font-weight: 700;
        }

        .available {
            display: inline-block;

            padding: 5px 12px;

            background: #e8f8ef;

            color: #24965a;

            border-radius: 50px;

            font-size: 13px;

            font-weight: 700;
        }


        /* =========================
           CENA
        ========================= */

        .price-wrapper {
            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 20px;

            max-width: 950px;

            margin: 0 auto;
        }

        .price-card {
            text-align: center;

            padding: 35px 25px;

            border: 1px solid #dfe8ec;

            border-radius: 16px;

            background: white;
        }

        .price-label {
            color: #687983;

            font-size: 15px;

            margin-bottom: 10px;
        }

        .price {
            font-size: 34px;

            font-weight: 800;

            color: #159bd3;

            margin-bottom: 8px;
        }

        .price span {
            font-size: 16px;
        }

        .price-card > p:last-child {
            color: #687983;
        }

        .discount {
            font-size: 40px;

            font-weight: 800;

            color: #159bd3;

            margin: 8px 0;
        }


        /* =========================
           FAQ
        ========================= */

        .faq-container {
            max-width: 850px;
        }

        .faq details {
            border-bottom: 1px solid #dfe7eb;

            padding: 20px 0;
        }

        .faq summary {
            cursor: pointer;

            font-size: 17px;

            font-weight: 700;

            list-style: none;

            position: relative;

            padding-right: 30px;
        }

        .faq summary::-webkit-details-marker {
            display: none;
        }

        .faq summary::after {
            content: "+";

            position: absolute;

            right: 0;
            top: 0;

            font-size: 22px;

            color: #159bd3;
        }

        .faq details[open] summary::after {
            content: "−";
        }

        .faq details p {
            color: #687983;

            padding-top: 15px;
        }


        /* =========================
           FORMA
        ========================= */

        .registration-section {
            padding: 100px 20px;

            background: linear-gradient(
                135deg,
                #eaf8ff,
                #ffffff
            );
        }

        .form-wrapper {
            width: 100%;

            max-width: 620px;

            margin: 0 auto;

            background: #ffffff;

            padding: 40px;

            border-radius: 20px;

            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .form-wrapper .logo {
            text-align: center;

            font-size: 30px;

            font-weight: 800;

            color: #159bd3;

            margin-bottom: 10px;
        }

        .title {
            text-align: center;

            font-size: 28px;

            color: #183b50;

            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;

            color: #777;

            font-size: 15px;

            margin-bottom: 30px;

            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;

            font-size: 15px;

            font-weight: 600;

            color: #263d4a;

            margin-bottom: 8px;
        }

        input,
        select {
            width: 100%;

            height: 50px;

            padding: 0 15px;

            border: 1px solid #d7e1e7;

            border-radius: 10px;

            font-size: 15px;

            background: #fff;

            color: #333;

            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #159bd3;
        }

        .swimming-options {
            display: flex;

            gap: 12px;
        }

        .swimming-option {
            flex: 1;
        }

        .swimming-option input {
            display: none;
        }

        .swimming-option label {
            height: 50px;

            border: 1px solid #d7e1e7;

            border-radius: 10px;

            display: flex;

            justify-content: center;
            align-items: center;

            cursor: pointer;

            font-weight: 600;

            color: #455963;

            transition: 0.2s;

            margin: 0;
        }

        .swimming-option input:checked + label {
            background: #159bd3;

            border-color: #159bd3;

            color: white;
        }

        .submit-btn {
            width: 100%;

            height: 54px;

            margin-top: 10px;

            border: none;

            border-radius: 10px;

            background: #159bd3;

            color: white;

            font-size: 16px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.2s;
        }

        .submit-btn:hover {
            background: #0d83b5;
        }


        /* =========================
           FOOTER
        ========================= */

        .footer {
            background: #183b50;

            color: white;

            text-align: center;

            padding: 40px 20px;
        }

        .footer-logo {
            color: #55c5f3;

            font-size: 28px;

            font-weight: 800;

            margin-bottom: 10px;
        }

        .footer p {
            color: #b8c9d2;

            font-size: 14px;

            margin-top: 5px;
        }


        /* =========================
           MOBILNI
        ========================= */

        @media (max-width: 900px) {

            .hero h1 {
                font-size: 42px;
            }

            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .price-wrapper {
                grid-template-columns: 1fr;

                max-width: 500px;
            }

            .location {
                grid-template-columns: 1fr;
            }
        }


        @media (max-width: 600px) {

            .hero {
                min-height: 580px;

                padding: 50px 15px;
            }

            .logo {
                font-size: 28px;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero-date {
                font-size: 22px;
            }

            .hero-text {
                font-size: 16px;
            }

            .section {
                padding: 65px 0;
            }

            .section-heading h2 {
                font-size: 30px;
            }

            .main-image img {
                height: 350px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .benefits {
                grid-template-columns: 1fr;
            }

            .schedule-row {
                padding: 15px;

                font-size: 14px;
            }

            .form-wrapper {
                padding: 25px 20px;
            }

            .title {
                font-size: 24px;
            }

            .swimming-options {
                flex-direction: column;
            }
        }

    </style>
</head>


<body>


    <!-- HERO -->

    <section class="hero">

        <div class="hero-content">

            <div class="logo">
                SwimGym
            </div>

            <div class="hero-badge">
                VIKEND MALIH PLIVAČA
            </div>

            <h1>
                Besplatan probni trening i procena nivoa
            </h1>

            <p class="hero-date">
                5. i 6. septembar
            </p>

            <p class="hero-text">
                Upoznajte naše trenere, procenite nivo vašeg deteta
                i napravite prvi korak ka sigurnijem plivanju.
            </p>

            <a href="#forma" class="hero-button">
                ZAUZMI MESTO
            </a>

        </div>

    </section>


    <!-- SLIKA -->

    <section class="image-section">

        <div class="container">

            <div class="main-image">

                <img
                    src="{{ asset('images/swimgym.jpg') }}"
                    alt="SwimGym"
                >

            </div>

        </div>

    </section>


    <!-- ŠTA DETE DOBIJA -->

    <section class="section">

        <div class="container">

            <div class="section-heading">

                <span>ŠTA DETE DOBIJA</span>

                <h2>
                    Probni trening prilagođen vašem detetu
                </h2>

                <p>
                    Tokom treninga naši treneri upoznaju dete,
                    procenjuju njegovo znanje i daju preporuku za nastavak.
                </p>

            </div>


            <div class="cards">

                <div class="card">

                    <div class="card-number">
                        01
                    </div>

                    <h3>
                        Trening 30 do 40 minuta
                    </h3>

                    <p>
                        Prilagođen trening prema uzrastu i trenutnom nivou deteta.
                    </p>

                </div>


                <div class="card">

                    <div class="card-number">
                        02
                    </div>

                    <h3>
                        Procena nivoa
                    </h3>

                    <p>
                        Procena trenutnog znanja i sposobnosti deteta u vodi.
                    </p>

                </div>


                <div class="card">

                    <div class="card-number">
                        03
                    </div>

                    <h3>
                        Preporuka za grupu
                    </h3>

                    <p>
                        Na osnovu procene dobijate preporuku za odgovarajući nivo.
                    </p>

                </div>


                <div class="card">

                    <div class="card-number">
                        04
                    </div>

                    <h3>
                        Bez obaveze
                    </h3>

                    <p>
                        Upoznajte naš način rada pre konačne odluke o upisu.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- ZAŠTO MI -->

    <section class="section section-light">

        <div class="container">

            <div class="section-heading">

                <span>ZAŠTO MI</span>

                <h2>
                    Zašto roditelji biraju SwimGym?
                </h2>

            </div>


            <div class="benefits">

                <div class="benefit">

                    <div class="benefit-icon">
                        ✓
                    </div>

                    <div>

                        <h3>
                            Privatni bazen
                        </h3>

                        <p>
                            Prijatno i kontrolisano okruženje za rad sa decom.
                        </p>

                    </div>

                </div>


                <div class="benefit">

                    <div class="benefit-icon">
                        ✓
                    </div>

                    <div>

                        <h3>
                            Iskusni treneri
                        </h3>

                        <p>
                            Treneri sa iskustvom u radu sa decom različitog uzrasta.
                        </p>

                    </div>

                </div>


                <div class="benefit">

                    <div class="benefit-icon">
                        ✓
                    </div>

                    <div>

                        <h3>
                            Za plivače i neplivače
                        </h3>

                        <p>
                            Program prilagođavamo trenutnom znanju svakog deteta.
                        </p>

                    </div>

                </div>


                <div class="benefit">

                    <div class="benefit-icon">
                        ✓
                    </div>

                    <div>

                        <h3>
                            Više od 10 godina iskustva
                        </h3>

                        <p>
                            Naš pristup zasnovan je na dugogodišnjem radu sa decom.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- GDE SMO -->

    <section class="section">

        <div class="container">

            <div class="section-heading">

                <span>GDE SMO</span>

                <h2>
                    Pronađite nas
                </h2>

                <p>
                    Nalazimo se na Novom Beogradu.
                </p>

            </div>


            <div class="location">

                <div class="location-info">

                    <h3>
                        SwimGym
                    </h3>

                    <p>
                        Bulevar Milutina Milankovića 120G
                    </p>

                    <p>
                        Beograd
                    </p>

                    <a
                        href="https://www.google.com/maps/search/?api=1&query=Bulevar+Milutina+Milankovića+120G+Beograd"
                        target="_blank"
                        class="map-button"
                    >
                        OTVORI MAPU
                    </a>

                </div>


                <div class="map-placeholder">

                    <span>
                        SwimGym
                    </span>

                    <p>
                        Bulevar Milutina Milankovića 120G
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- TERMINI -->

    <section class="section section-light">

        <div class="container">

            <div class="section-heading">

                <span>TERMINI</span>

                <h2>
                    Odaberite termin
                </h2>

                <p>
                    Izaberite jedan od dostupnih termina za probni trening.
                </p>

            </div>


            <div class="schedule">

                <div class="schedule-row schedule-header">

                    <div>
                        Datum
                    </div>

                    <div>
                        Vreme
                    </div>

                    <div>
                        Status
                    </div>

                </div>


                <div class="schedule-row">

                    <div>
                        5.9.
                    </div>

                    <div>
                        09:00
                    </div>

                    <div>
                        <span class="available">
                            Slobodno
                        </span>
                    </div>

                </div>


                <div class="schedule-row">

                    <div>
                        5.9.
                    </div>

                    <div>
                        12:30
                    </div>

                    <div>
                        <span class="available">
                            Slobodno
                        </span>
                    </div>

                </div>


                <div class="schedule-row">

                    <div>
                        6.9.
                    </div>

                    <div>
                        09:00
                    </div>

                    <div>
                        <span class="available">
                            Slobodno
                        </span>
                    </div>

                </div>


                <div class="schedule-row">

                    <div>
                        6.9.
                    </div>

                    <div>
                        12:30
                    </div>

                    <div>
                        <span class="available">
                            Slobodno
                        </span>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CENA -->

    <section class="section">

        <div class="container">

            <div class="section-heading">

                <span>CENA</span>

                <h2>
                    Mesečna članarina
                </h2>

            </div>


            <div class="price-wrapper">

                <div class="price-card">

                    <p class="price-label">
                        Jedno dete
                    </p>

                    <div class="price">
                        7.200 <span>RSD</span>
                    </div>

                    <p>
                        Mesečna članarina
                    </p>

                </div>


                <div class="price-card">

                    <p class="price-label">
                        Dvoje dece
                    </p>

                    <div class="price">
                        13.200 <span>RSD</span>
                    </div>

                    <p>
                        Mesečna članarina
                    </p>

                </div>


                <div class="price-card">

                    <p class="price-label">
                        Prijava
                    </p>

                    <div class="discount">
                        -10%
                    </div>

                    <p>
                        Za prijave tokom prve nedelje
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- ČESTA PITANJA -->

    <section class="section section-light">

        <div class="container faq-container">

            <div class="section-heading">

                <span>ČESTA PITANJA</span>

                <h2>
                    Sve što želite da znate
                </h2>

            </div>


            <div class="faq">

                <details>

                    <summary>
                        Da li dete mora da zna da pliva?
                    </summary>

                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Program se prilagođava trenutnom nivou znanja deteta.
                    </p>

                </details>


                <details>

                    <summary>
                        Koliko traje probni trening?
                    </summary>

                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Probni trening traje između 30 i 40 minuta.
                    </p>

                </details>


                <details>

                    <summary>
                        Za koji uzrast je program namenjen?
                    </summary>

                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Program je namenjen deci različitog uzrasta i nivoa znanja.
                    </p>

                </details>


                <details>

                    <summary>
                        Šta dete treba da ponese?
                    </summary>

                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Sve potrebne informacije roditelji dobijaju prilikom prijave.
                    </p>

                </details>


                <details>

                    <summary>
                        Kako izgleda nastavak nakon probnog treninga?
                    </summary>

                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Nakon procene dobijate preporuku za nastavak programa.
                    </p>

                </details>

            </div>

        </div>

    </section>


    <!-- TVOJA FORMA -->

    <section class="registration-section" id="forma">

        <div class="form-wrapper">

            <div class="logo">
                SwimGym
            </div>

            <h1 class="title">
                Prijavite dete za čas plivanja
            </h1>

            <p class="subtitle">
                Popunite formu i zauzmite mesto za željeni termin.
            </p>


            <form
                id="registrationForm"
                action="{{ route('prijava.submit') }}"
                method="POST"
            >

                @csrf


                <div class="form-group">

                    <label for="child_name">
                        Ime i prezime deteta
                    </label>

                    <input
                        type="text"
                        id="child_name"
                        name="child_name"
                        placeholder="Ime i prezime deteta"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="age">
                        Godine deteta
                    </label>

                    <select
                        id="age"
                        name="age"
                        required
                    >

                        <option value="">
                            Izaberite godine
                        </option>

                        @for ($age = 4; $age <= 10; $age++)

                            <option value="{{ $age }}">
                                {{ $age }} godina
                            </option>

                        @endfor

                    </select>

                </div>


                <div class="form-group">

                    <label>
                        Da li dete zna da pliva?
                    </label>


                    <div class="swimming-options">

                        <div class="swimming-option">

                            <input
                                type="radio"
                                id="swimmer"
                                name="swimming_level"
                                value="Plivač"
                                required
                            >

                            <label for="swimmer">
                                Plivač
                            </label>

                        </div>


                        <div class="swimming-option">

                            <input
                                type="radio"
                                id="non_swimmer"
                                name="swimming_level"
                                value="Neplivač"
                            >

                            <label for="non_swimmer">
                                Neplivač
                            </label>

                        </div>

                    </div>

                </div>


                <div class="form-group">

                    <label for="appointment">
                        Željeni termin
                    </label>

                    <select
                        id="appointment"
                        name="appointment"
                        required
                    >

                        <option value="">
                            Izaberite termin
                        </option>

                        <option value="5.9. - 09:00">
                            5.9. — 09:00
                        </option>

                        <option value="5.9. - 12:30">
                            5.9. — 12:30
                        </option>

                        <option value="6.9. - 09:00">
                            6.9. — 09:00
                        </option>

                        <option value="6.9. - 12:30">
                            6.9. — 12:30
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label for="parent_name">
                        Ime i prezime roditelja
                    </label>

                    <input
                        type="text"
                        id="parent_name"
                        name="parent_name"
                        placeholder="Ime i prezime roditelja"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="phone">
                        Broj telefona
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="06X XXX XXXX"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="submit-btn"
                >
                    ZAUZMI MESTO
                </button>

            </form>

        </div>

    </section>


    <!-- FOOTER -->

    <footer class="footer">

        <div class="container">

            <div class="footer-logo">
                SwimGym
            </div>

            <p>
                Škola plivanja za decu i odrasle.
            </p>

            <p>
                Bulevar Milutina Milankovića 120G, Beograd
            </p>

        </div>

    </footer>


</body>
</html>