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
                bottom: 0cm;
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
        {{-- <header>
            <table style="width: 100%;">
                <tr>
                    <td>
                        <div class="logo">
                            @if (!$purchaseBill->team->owner->company->getLogoAttribute()->isEmpty() || (isset($purchaseBill->team->owner->company->logo[0]) && file_exists($purchaseBill->team->owner->company->logo[0]['preview_thumbnail'])))
                                <img src="{{ $purchaseBill->team->owner->company->logo[0]['preview_thumbnail'] }}" alt="Company Logo" style="border: 2px solid #000; border-radius: 50%;">
                            @endif
                        </div>
                    </td>
                    <td style="vertical-align: top;">
                        <div class="company-info">
                            <b>{{ $purchaseBill->team->owner->company->name }}</b><br>
                            <span>{{ $purchaseBill->team->owner->company->address }}</span><br>
                            <span>{{ $purchaseBill->team->owner->company->poscode }} {{ $purchaseBill->team->owner->company->city }}</span><br>
                            <span>{{ $purchaseBill->team->owner->company->state }} </span><br>
                            <span>{{ $purchaseBill->team->owner->company->country }}</span><br>
                            <span>{{ $purchaseBill->team->owner->company->phone_no }}</span><br>
                            <span>{{ $purchaseBill->team->owner->company->email }}</span>
                        </div>
                    </td>
                </tr>
            </table>
        </header> --}}

        {{-- <hr> --}}

        <br/>

        <table style="width: 100%;">
            <tr>
                <td style="">
                    <b style="text-transform: uppercase;color:#6b7280;">Bill From</b>
                    <br/> <br/>
                    <b style="text-transform: uppercase;">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->company_name : '' }} </b>
                    <br/>

                    <span style="text-transform: capitalize;">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->name : '' }} </span>
                    <br/>

                    <span style="text-transform: capitalize;">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->address : '' }} </span>
                    <br/>

                    <span style="text-transform: capitalize;">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->city : '' }} </span>
                    <br/>

                    <span style="text-transform: capitalize;">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->postcode : '' }} {{ $purchaseBill->supplier_id ? $purchaseBill->supplier->state : '' }} </span>
                    <br/>

                    <span style="text-transform: capitalize;">{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->country : '' }} </span>

                    <span>{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->phone_no : '' }} </span>
                    <br/>

                    <span>{{ $purchaseBill->supplier_id ? $purchaseBill->supplier->email : '' }} </span>
                </td>
                <td style="vertical-align: top;text-align:right;">
                    <div style=" text-align:right; color:#000000;">
                        <table style="margin-left:auto; margin-right:0;">
                            <tr>
                                <th style="text-align:right;font-size: 1.5rem;" colspan="2"><b>{{ $purchaseBill->order_number }}</b>
                                    <br/><br/>
                                </th>
                            </tr>
                            <tr>
                                <th style="text-align:left;">
                                    Bill Date
                                </th>
                                <td style="text-align:left;">
                                    : {{ $purchaseBill->order_date ? \Carbon\Carbon::parse($purchaseBill->order_date)->format('d F Y') : '-' }}
                                </td>
                            </tr>
                            <tr>
                                <th style="text-align:left;">
                                    Due Date
                                </th>
                                <td style="text-align:left;">
                                    : {{ $purchaseBill->expected_delivery_date ? \Carbon\Carbon::parse($purchaseBill->expected_delivery_date)->format('d F Y') : '-' }}
                                </td>
                            </tr>
                        </table>
                    </div>

                </td>
            </tr>
        </table>

        <br/> <br/>

        <div>
            <table class="table table-bordered2" style="width:100%;">
                <thead>
                    <tr style="background-color:#1e293b;color:#FFFFFF;">
                        <th style="width:45%; text-align:left; padding-left: 10px;">Items</th>
                        <th style="width:5%">Quantity</th>
                        <th style="width:16%">Price</th>
                        <th style="width:16%">Discount</th>
                        <th style="width:16%">Amount</th>
                    </tr><!-- /.TR -->
                </thead>
                <tbody>
                    @php
                        $total_amount = 0;
                        $total_price = 0;
                        $total_discount = 0;
                    @endphp
                    @if ($purchaseBill->purchaseBillItems->count() > 0)
                        @foreach ($purchaseBill->purchaseBillItems as $purchaseBillItem)
                            <tr style="border-bottom: 1px solid #000;">
                                <td style="vertical-align: top;text-align:left; padding: 6px 6px">
                                    <span style="font-weight: bold; color: #333;text-transform: capitalize;">{{ $purchaseBillItem->product->name }}</span>

                                    <p style="padding-top: 4px;">
                                        {!! nl2br(e($purchaseBillItem->description)) !!}
                                    </p>
                                </td>
                                <td style="vertical-align: top; padding: 6px 6px">
                                    {{ $purchaseBillItem->quantity }}
                                </td>
                                <td style="vertical-align: top; padding: 6px 6px">
                                    RM {{ number_format($purchaseBillItem->price_per_unit, 2) }}
                                </td>
                                <td style="vertical-align: top; padding: 6px 6px">
                                    RM {{ number_format($purchaseBillItem->discount, 2) }}
                                </td>
                                <td style="vertical-align: top; padding: 6px 6px">
                                    RM {{ number_format($purchaseBillItem->total, 2) }}
                                </td>
                            </tr>
                            @php
                                $total_price += $purchaseBillItem->price_per_unit * $purchaseBillItem->quantity;
                                $total_amount += $purchaseBillItem->total;
                                $total_discount += $purchaseBillItem->discount;
                            @endphp
                        @endforeach
                    @else
                        <tr style="border-bottom: 1px solid #000;">
                            <td colspan="4" style="text-align: center;">
                                @if ($purchaseBill->journal_id && $purchaseBill->journal->is_openbalance == '1')
                                    <p style="font-style: italic; font-weight: 600; color: #e53e3e;">This purchaseBill is generated from the opening balance.</p>
                                @else
                                    <p style="font-style: italic; color: #333;">You have not added any items.</p>
                                @endif
                            </td>
                        </tr>

                    @endif

                    <tr style="border-top: 1px solid #000;">
                        <td colspan="4" style="width:50%;text-align: right;font-weight: bold; padding: 12px 6px 2px 6px;">
                            Sub Total
                        </td>
                        <td style="width:20%;text-align: center; padding: 12px 6px 2px 6px;">
                            @if ($purchaseBill->journal_id && $purchaseBill->journal->is_openbalance == '1')
                                RM {{ number_format($purchaseBill->total_amount, 2) }}
                            @else
                                RM {{ number_format($total_price, 2) }}
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <td colspan="4" style="width:50%;text-align: right;font-weight: bold; padding: 2px 6px">
                            Discount
                        </td>
                        <td style="width:20%;text-align: center; padding: 2px 6px">
                            @if ($purchaseBill->journal_id && $purchaseBill->journal->is_openbalance == '1')
                                RM {{ number_format($purchaseBill->total_amount, 2) }}
                            @else
                                RM {{ number_format($total_discount, 2) }}
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <td colspan="4" style="width:50%;text-align: right;font-weight: bold; padding: 2px 6px">
                            Total
                        </td>
                        <td style="width:20%;text-align: center; padding: 2px 6px">
                            @if ($purchaseBill->journal_id && $purchaseBill->journal->is_openbalance == '1')
                                RM {{ number_format($purchaseBill->total_amount, 2) }}
                            @else
                                RM {{ number_format($total_amount, 2) }}
                            @endif
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <br/><br/>

        @if($purchaseBill->notes)
            <div style="grid-column: span 12;">
                <div style="margin-bottom: 10px;">
                    <label style="display: block; font-weight: bold;">Notes / Terms</label>

                    <br />
                    <span style="">
                        {!! nl2br(e($purchaseBill->notes )) !!}</span>
                </div>
            </div>
        @endif

        @if($purchaseBill->terms)
            <footer>
                <p>{!! nl2br(e($purchaseBill->terms)) !!}</p>
            </footer>
        @endif
</body>
</html>