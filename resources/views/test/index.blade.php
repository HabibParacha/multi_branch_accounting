<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>

        @font-face {
            font-family: "Biro";
            font-style: normal;
            font-weight: 400;
            src: url('{{ public_path("fonts/BiroScript-Regular.ttf") }}') format('truetype');
        }
        body {
            font-family: "Biro", sans-serif;            
           
        }

        h1 {
            margin-top: 20px;
        }

        /* Logo at the center of the header */
        .header-logo {
            width: 150px; /* Adjust logo size */
            margin: 0 auto;
            display: block;
        }

        /* QR Code as footer in the bottom-right corner */
        .qr-code {
            position: absolute;
            bottom: 10px;
            right: 10px;
            width: 100px; /* Adjust QR code size */
            height: auto;
        }

        /* Center content (main body) */
        .content {
            padding: 50px 0; /* Adjust padding for spacing */
        }

        /* If you need more style on the logo in the body, for example */
        .center-image {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Header with logo -->
    <img class="header-logo" src="data:image/png;base64,{{ $base64Image }}" alt="Logo" />

    <!-- Main content area -->
    <div class="content">
        <h1>Handwriting Font Example</h1>
    </div>

    <!-- QR Code at the bottom-right -->
    <div class="qr-code">
        <img src="{{ $qrCodeImage }}" alt="QR Code" />
    </div>
</body>
</html>
