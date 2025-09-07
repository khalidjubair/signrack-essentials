<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>LED Sign City Essentials</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Raleway:100,600" rel="stylesheet" type="text/css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <!-- Styles -->
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-weight: 100;
                height: 100vh;
                margin: 0;
            }
            ul li{
                color: #000;
                padding: 5px 0;
                font-weight: 500;
            }
            header{
                margin-top: 40px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <header>
                <h1>LED Sign City Essentials</h1>
            </header>

            <ul>
                <li>
                    Customer Name: {{$leads['customer_name']}}
                </li>
                <li>
                    Company: {{$leads['company_name']}}
                </li>
                <li>
                    Phone Number: {{$leads['phone_number']}}
                </li>
                <li>
                    Email Address: {{$leads['email_address']}}
                </li>
                <li>
                    ZIP Code: {{$leads['zip_code']}}
                </li>
                <li>
                    Source Link: {{$leads['source']}}
                </li>
                <li>
                    ZIP Code: {{$leads['street_address']}}
                </li>
                <li>
                    Visibility: {{$leads['visibility']}}
                </li>
                <li>
                    Height: {{$leads['height']}}
                </li>
                <li>
                    Width: {{$leads['width']}}
                </li>
                <li>
                    Display Model: {{$leads['display_model']}}
                </li>
                <li>
                    Pixel Pitch: {{$leads['pixel_pitch']}}
                </li>
                <li>
                    Installation: {{$leads['installation']}}
                </li>
                <li>
                    Structure Exist: {{$leads['existing_structure']}}
                </li>
                <li>
                    Backlit Needed: {{$leads['backlit']}}
                </li>
                <li>
                    lightbox Height: {{$leads['lightbox_height']}}
                </li>
                <li>
                    Lightbox Width: {{$leads['lightbox_width']}}
                </li>
                <li>
                    Price: {{$leads['price']}}
                </li>
                <li>
                    Request Date: {{$leads['created_at']}}
                </li>

            </ul>

            <a href="{{ route('leads.index') }}">Back to the lists</a>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    </body>
    
</html>

