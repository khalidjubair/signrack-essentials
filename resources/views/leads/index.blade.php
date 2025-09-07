<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>LED Sign City Essentials</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Raleway:100,600" rel="stylesheet" type="text/css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
        <!-- Styles -->
        <style> 
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-weight: 100;
                height: 100vh;
                margin: 0;
            }
            header{
                margin-top: 40px;
            }
            tr.selected {
                background-color: #d0f0c0;
            }
            .btn.btn-primary-custom{
                border-radius: 8px;
                background: var(--CTA-Blue, #1752BD);
                padding: 8px 30px 8px 30px;
                margin: 20px 0;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <header>
                <h1>LED Sign City Essentials</h1>
            </header>
            <div>
            <a href="{{ route('customers.export') }}" class="btn btn-primary btn-primary-custom">Export to Excel</a>
            <!-- <label>Start Date:</label>
            <input type="text" id="minDate" name="minDate" class="datepicker">
            <label>End Date:</label>
            <input type="text" id="maxDate" name="maxDate" class="datepicker"> -->
        </div>
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Company</th>
                    <th>Phone Number</th>
                    <th>Email Address</th>
                    <th>Height</th>
                    <th>Visibility</th>
                    <th>Width</th>
                    <th>Display Model</th>
                    <th>Date</th> <!-- New Date Column -->
                </tr>
                </thead>
                <tbody>
                    @foreach($model_data as $customer)
                        <tr>
                            <td>
                                <p><a href="{{ route('leads.show', $customer->id) }}">{{ $customer['customer_name'] }}</a></p>
                            </td>
                            <td>
                                <p>{{$customer['company_name']}}</p>
                            </td>
                            <td>
                                <p>{{$customer['phone_number']}}</p>
                            </td>
                            <td>
                                <p>{{$customer['email_address']}}</p>
                            </td>
                            <td>
                                <p>{{$customer['visibility']}}</p>
                            </td>
                            <td>
                                <p>{{$customer['height']}}</p>
                            </td>
                            <td>
                                <p>{{$customer['width']}}</p>
                            </td>
                            <td>
                                <p>{{$customer['display_model']}}</p>
                            </td>
                            <td>
                                <p>{{$customer['created_at']->format('Y-m-d')}}</p>
                            </td> <!-- Format the date as needed -->
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
        <script>
            $(document).ready(function() {
                // Initialize the datepicker (if still needed elsewhere)
                $(".datepicker").datepicker({
                    dateFormat: 'yy-mm-dd'
                });

                // Initialize DataTable without min/max filtering and export functionality
                var table = $('.table').DataTable({
                    columnDefs: [
                        {
                            targets: [4, 5], // Example of hiding height and width columns
                            visible: false
                        },
                        {
                            targets: [7], // The date column (assuming it’s the 8th column, adjust index if needed)
                            type: 'date'
                        }
                    ],
                    select: true, // Enable row selection
                    order: [[7, 'desc']] // Sort by the date column
                });
            });


        </script>
    </body>
    
</html>