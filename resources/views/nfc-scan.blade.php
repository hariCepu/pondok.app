<!DOCTYPE html>
<html>
<head>

    <title>NFC RFID SCAN</title>

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <style>

        body{
            font-family: Arial;
            text-align:center;
            padding:30px;
        }

        button{
            padding:15px 30px;
            font-size:20px;
        }

        #result{
            margin-top:20px;
            font-size:22px;
            color:green;
        }

    </style>

</head>

<body>

    <h1>SCAN KARTU NFC</h1>

    <button id="scanButton">

        START SCAN

    </button>

    <div id="result"></div>

    <script>

        const result =
            document.getElementById('result');

        document
            .getElementById('scanButton')
            .addEventListener('click', async () => {

            try {

                const ndef = new NDEFReader();

                await ndef.scan();

                result.innerHTML =
                    'Menunggu kartu NFC...';

                ndef.onreading = async (event) => {

                    const uid =
                        event.serialNumber;

                    result.innerHTML =
                        'UID: ' + uid;

                    /*
                    |--------------------------------------------------------------------------
                    | KIRIM KE API LARAVEL
                    |--------------------------------------------------------------------------
                    */

                    const response =
                        await fetch(
                            '/api/rfid-scan',
                            {

                                method: 'POST',

                                headers: {

                                    'Content-Type':
                                        'application/json'

                                },

                                body: JSON.stringify({

                                    device_code:
                                        'HP-NFC-01',

                                    uid: uid

                                })

                            }
                        );

                    const data =
                        await response.json();

                    console.log(data);

                    result.innerHTML =
                        'RFID BERHASIL<br>' +
                        uid;

                };

            } catch (error) {

                console.error(error);

                result.innerHTML =
                    'HP tidak support NFC';

            }

        });

    </script>

</body>
</html>