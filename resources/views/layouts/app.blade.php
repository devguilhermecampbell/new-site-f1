<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyRank - F1</title>
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,400;0,700;1,900&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #0a0a0a;
            color: white;
            margin: 0;
            font-family : sans-serif;

        }

        .f1-line {
            width: 100%;
            height: 5px;
            background-color: #e10600;
            position: relative;
        }

        .f1-line::after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            border-style: solid;
            border-width: 0 0 5px 50px;
            border-color: transparent transparent transparent #0a0a0a;
        }

        .container {
        max-width: 1200px; /* Largura máxima do site */
        margin: 0 auto;    /* Centraliza na tela */
        padding: 20px;     /* Dá um respiro nas laterais */
        }

h1 {
    font-size: 3rem;
    font-weight: 900;
    font-style: italic;
    text-transform: uppercase; /*maiúsculas*/
    color: #ffffff;
    border-left: 8px solid #e10600;
    padding-left: 15px;
}
    </style>
</head>
<body>
    <div class="f1-line"></div>

    <div class="container">
        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>