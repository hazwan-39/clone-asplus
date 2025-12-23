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
                    @if (!$company->getLogoAttribute()->isEmpty() || (isset($company->logo[0]) && file_exists($company->logo[0]['preview_thumbnail'])))
                        <img src="{{ $company->logo[0]['preview_thumbnail'] }}" alt="Company Logo" style="border: 2px solid #000; border-radius: 50%;">
                    @endif
                </div>

                <br/>

                <b style="text-transform: uppercase;color:#6b7280;">{{ $company->name }}</b>
                <br/>
                @if($company->address)
                <span
                    style="text-transform: capitalize;">{{ $company->address ? $company->address : '' }}
                </span>
                <br />
                @endif

                @if($company->poscode || $company->city)
                <span
                    style="text-transform: capitalize;">{{ $company->poscode ? $company->poscode : '' }} {{ $company->city ? $company->city : '' }}
                </span>
                <br />
                @endif

                @if($company->state)
                <span
                    style="text-transform: capitalize;">{{ $company->state ? $company->state : '' }}
                    </span>
                <br />
                @endif

                @if($company->country)
                <span
                    style="text-transform: capitalize;">{{ $company->country ? $company->country : '' }}
                </span>
                <br/>
                @endif
                <span>Tel: {{ $company->phone_no ?? '-' }}</span> | <span>Email: {{ $company->email ?? '-'}}</span>
            </div>
        </header>

        <br/>

        <hr>

        <table style="width: 100%;">
            <tr>
                <td style="">
                    <b style="text-transform: uppercase;color:#6b7280;">Payment To</b>
                    <br/> <br/>
                    <b style="text-transform: uppercase;">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->company_name : '' }} </b>
                    <br/>

                    <span style="text-transform: capitalize;">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->name : '' }} </span>
                    <br/>

                    <span style="text-transform: capitalize; display: block;">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->address : '' }}</span>
                    <span style="text-transform: capitalize; display: block;">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->city : '' }}</span>
                    <span style="text-transform: capitalize; display: block;">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->state : '' }} {{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->postcode : '' }}</span>
                    <span style="text-transform: capitalize; display: block;">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->country : '' }}</span>
                    <span style="display: block;">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->phone_no : '' }}</span>
                    <span style="display: block;">{{ $payment->purchaseBill->supplier_id ? $payment->purchaseBill->supplier->email : '' }}</span>

                </td>
                <td style="vertical-align: top;text-align:right;">
                    <div style=" text-align:right; color:#000000;">
                        <table style="margin-left:auto; margin-right:0;">
                            <tr>
                                <th style="text-align:right;font-size: 1.5rem;" colspan="2">
                                    <b>Payment Voucher</b>
                                    <br/>
                                </th>
                            </tr>
                            <tr>
                                <th style="text-align:left;">
                                    Reference
                                </th>
                                <td style="text-align:left;">
                                    : {{ $payment->purchaseBill->order_number}}
                                </td>
                            </tr>
                            <tr>
                                <th style="text-align:left;">
                                    Receipt Date
                                </th>
                                <td style="text-align:left;">
                                    : {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d F Y') : '-' }}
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
                    <th style="width:15%;text-align:left;">
                        Paid By
                    </th>
                    <td style="text-align:left;">
                        : <span>{{ $payment->purchaseBill->supplier->name}}</span>
                    </td>
                </tr>
                <tr>
                    <th style="text-align:left;">
                        Amount Paid
                    </th>
                    <td style="text-align:left;">
                        : <span>{{ number_format($payment->payment_amount, 2)}}</span>
                    </td>
                </tr>
                <tr>
                    <th style="text-align:left;">
                        For Payment Of
                    </th>
                    <td style="text-align:left;">
                        : <span>Payment for  {{ $payment->purchaseBill->order_number }}</span>
                    </td>
                </tr>
                <tr>
                    <th style="text-align:left;">
                        Payment Method
                    </th>
                    <td style="text-align:left;text-transform:capitalize">
                        : <span>{{ $payment->payment_method }}</span>
                    </td>
                </tr>
            </table>
        </div>

        <div>
            <br/>
            <hr>
            <br/>

            <table style="width: 100%;">
                <tr>
                    <td style="">
                    </td>
                    <td style="vertical-align: top;text-align:right;">
                        <div style=" text-align:right; color:#000000;">
                            <table style="margin-left:auto; margin-right:0;">
                                <tr>
                                    <th style="text-align:right;">
                                        Total Amount :
                                    </th>
                                    <td style="text-align:left;">
                                        <span class="font-semibold">RM {{ number_format($payment->purchaseBill->total_amount,2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th style="text-align:right;">
                                        Amount Paid :
                                    </th>
                                    <td style="text-align:left;">
                                        <span class="font-semibold">RM {{ number_format($payment->payment_amount,2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th style="text-align:right;">
                                        Remaining Balance :
                                    </th>
                                    <td style="text-align:left;">
                                        <span class="font-semibold">RM {{ number_format($balance,2) }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        @if($payment->remark)
        <br/><br/>
            <div style="grid-column: span 12;">
                <div style="margin-bottom: 10px;">
                    <label style="display: block; font-weight: bold;">Notes:</label>

                    <br />
                    <span style="">{{ $payment->remark }}</span>
                </div>
            </div>
        @endif


        <footer>
            <hr>
            
        </footer>
    </body>
</html>