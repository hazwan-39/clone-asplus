<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <style>
            /* @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@100;300&display=swap'); */
            /**
                Set the margins of the page to 0, so the footer and the header
                can be of the full height and width !
                **/
            @page {
                margin: 0px 0px;
                font-family: 'Roboto', sans-serif;
            }

            header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                /* margin-bottom: 10px; */
                padding: 10px 0px;
                /* background-color: #0011ff; */
            }

            footer {
                position: fixed;
                bottom: 1.5cm;
                left: 0cm;
                right: 0cm;
                height: 1cm;

                padding: 10px;
                /* background-color: #0011ff; */
                color: #6b7280;
                text-align: center;
            }

            /* body {
                    margin-left: 10px;
                    margin-right: 10px;
                    margin-top: 10px;
                    margin-bottom: 10px;
            } */

            /** Define now the real margins of every page in the PDF **/
            body {
                font-size:12px;
                font-family: 'Roboto', sans-serif;

                margin-top: 20px;
                margin-left: 30px;
                margin-right: 30px;
                margin-bottom: 10px;

            }

            tr.separated td {
                /* set border style for separated rows */
                border-bottom: 1px solid black;
                border: 1px solid black;
                padding: 5px;

            }

            tr.separated th {
                /* set border style for separated rows */
                border-bottom: 1px solid black;
                border: 1px solid black;
                padding: 5px;

            }

            table {
                /* make the border continuous (without gaps between columns) */
                border-collapse: collapse;
                font-family: 'Roboto', sans-serif;
                /* border:2px solid black; */
            }

            .row {
                margin-left:-5px;
                margin-right:-5px;
            }

            .column {
                float: left;
                width: 50%;
                padding: 1px;
            }

            /* Clearfix (clear floats) */
            .row::after {
                content: "";
                clear: both;
                display: table;
            }

            th, td {
                padding-left: 5px;
            }

            table.table-bordered2{
                text-align: center;
                /* border:2px solid white; */
                margin-top:3px;

            }

            table.table-bordered2 > thead > tr > th{
                /* border:2px solid white; */
                border-bottom: 3px solid white;
                padding: 3px;

            }

            table.table-bordered2 > tbody > tr > td{
                /* border:2px solid white; */
                padding: 3px;

            }

            .logo img {
                max-width: 80px;
                max-height: 80px;
            }

            .company-info {

                text-align: right;
                /* color: #000; */
            }

            .company-info b {
                text-transform: uppercase;
            }

            .company-info span {
                text-transform: capitalize;
            }
        </style>
    </head>
    <body>
        <header>
            <div style="text-align:center;">
                <div class="logo">
                    <img class="mx-auto h-12 w-auto" src="{{ config('app.url') }}/logo/logo.png" alt="Your Company">
                </div>

                <br/>

                <b style="text-transform: uppercase;color:#6b7280;">AS Plus Technology Sdn Bhd</b>
                <br/>
                <span style="text-transform: capitalize;">L02-91, Menara Shaftsbury, Jalan Alamanda, Presint 14, 60000 Putrajaya.</span>
                <br/>
                <span>Tel: 011-53503022</span> | <span>Email: akaunsimple.my@gmail.com</span>
            </div>
        </header>

        <br/>

        <hr>

        <table style="width: 100%;">
            <tr>
                <td style="">
                    <b style="text-transform: uppercase;color:#6b7280;">Bill to</b>
                    <br/> <br/>
                    <b style="text-transform: uppercase;">{{ $subscription->company->name }} </b>
                    <br/>

                    <span style="text-transform: capitalize; display: block;">{{ $subscription->company->address }}</span>
                    <span style="text-transform: capitalize; display: block;">{{ $subscription->company->city }}</span>
                    <span style="text-transform: capitalize; display: block;">{{ $subscription->company->state }} {{ $subscription->company->postcode }}</span>
                    <span style="text-transform: capitalize; display: block;">{{ $subscription->company->country }}</span>
                    <span style="display: block;">{{ $subscription->company->phone_no }}</span>
                    <span style="display: block;">{{ $subscription->company->email }}</span>

                </td>
                <td style="vertical-align: top;text-align:right;">
                    <div style=" text-align:right; color:#000000;">
                        <table style="margin-left:auto; margin-right:0;">
                            <tr>
                                <th style="text-align:right;font-size: 1.5rem;" colspan="2">
                                    <b>Receipt</b>
                                    <br/>
                                </th>
                            </tr>
                            <tr>
                                <th style="text-align:left;">
                                    Reference
                                </th>
                                <td style="text-align:left;">
                                    : {{ $subscription->order_ref }}
                                </td>
                            </tr>
                            <tr>
                                <th style="text-align:left;">
                                    Receipt Date
                                </th>
                                <td style="text-align:left;">
                                    : {{ $subscription->payment_paid_at ? \Carbon\Carbon::parse($subscription->payment_paid_at)->format('d F Y') : '-' }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        <br/><br/>

        <div>
            <table style="width: 100%;">
                <tr>
                    <th colspan="2" style="text-align:center;font-size: 1.2rem;">
                        Payment Information
                        <br/><br/>
                    </th>
                </tr>
                <tr>
                    <th style="text-align:left;">
                        Amount Paid
                    </th>
                    <td style="text-align:left;">
                        : <span>{{ number_format($subscription->price, 2)}}</span>
                    </td>
                </tr>
                <tr>
                    <th style="text-align:left;">
                        For Payment Of
                    </th>
                    <td style="text-align:left;">
                        : <span>Payment for Subscription {{ $subscription->package->name }}</span>
                    </td>
                </tr>
                <tr>
                    <th style="text-align:left;">
                        Payment Method
                    </th>
                    <td style="text-align:left;text-transform:capitalize">
                        : <span>{{ $subscription->payment_type }}</span>
                    </td>
                </tr>
            </table>
        </div>

        <div>
            <br/>
            <hr>
            <div style="text-align:center">Note: <b>This receipt is computer generated and no signature is required.</b></div>
            <br/>
        </div>
    </body>
</html>
