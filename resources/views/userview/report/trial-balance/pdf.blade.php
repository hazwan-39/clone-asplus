<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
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
            font-size: 12px;
            font-family: 'Roboto', sans-serif;

            margin-top: 20px;
            margin-left: 30px;
            margin-right: 30px;
            margin-bottom: 10px;

        }

        td.double-line {
            position: relative;
            border-bottom: 2px double #000;
            /* Adjust the color and style as needed */
        }

        span.currency-label {
            position: absolute;
            left: 6px;
            /* Adjust the left position as needed */
            top: 6px;
            /* Adjust the top position as needed */
        }

        span.currency-label-2 {
            margin-right: 6px;
            /* Adjust the margin as needed for spacing */
        }
    </style>
</head>

<body>
    @php
    use Carbon\Carbon;
    function calculateAmount($value, $year, $month = 'all', $startMonthNumber, $endMonthNumber, $dateRangeType = 'month', $customFrom = null, $customTo = null)
    {
    $netValue = 0;

    if ($dateRangeType === 'custom' && $customFrom && $customTo) {
    $dateFrom = Carbon::parse($customFrom)->startOfDay();
    $dateTo = Carbon::parse($customTo)->endOfDay();
    } else {
    $dateFrom = Carbon::create($year, $startMonthNumber, 1)
    ->subYear()
    ->startOfDay();
    $dateTo = Carbon::create($year, $endMonthNumber, 1)
    ->endOfMonth()
    ->endOfDay();

    if ($startMonthNumber == 1) {
    if ($month == 'all') {
    $dateFrom = Carbon::now()
    ->setYear($year)
    ->startOfYear();
    $dateTo = Carbon::now()
    ->setYear($year)
    ->endOfYear();
    } else {
    $dateFrom = Carbon::now()
    ->setYear($year)
    ->setMonth($month + 1)
    ->startOfMonth();
    $dateTo = Carbon::now()
    ->setYear($year)
    ->setMonth($month + 1)
    ->endOfMonth();
    }
    }
    }

    $journalItem = \App\Models\JournalEntryItem::where('account_id', $value)
    ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo, $month, $dateRangeType) {
    $subquery->whereBetween('date', [$dateFrom, $dateTo])->where(function ($query) {
    $query->where('status', 'complete')->orWhereNull('status');
    });

    if ($dateRangeType === 'month' && $month == 'all') {
    $subquery->where('is_carry_monthly', 'no');
    }
    })
    ->get();

    foreach ($journalItem as $item) {
    $netValue += $item->debit_amount - $item->credit_amount;
    }

    return $netValue;
    }
    @endphp

    <header>
        <div style="text-align: center;font-weight: bold;">
            <h1 style="text-transform: uppercase;"><b>Trial Balance</b></h1>
            <span style="text-transform: uppercase;">{{ auth()->user()->company->name }}</span><br>
            <span style="text-transform: uppercase;">
                @if (auth()->user()->company->registration_no)
                ({{ auth()->user()->company->registration_no }})
                @endif
            </span><br>
            <span> As of
                @if (isset($dateRangeType) && $dateRangeType === 'custom' && isset($customFrom) && isset($customTo) && $customFrom && $customTo)
                {{ \Carbon\Carbon::parse($customFrom)->format('d/m/Y') }}
                - {{ \Carbon\Carbon::parse($customTo)->format('d/m/Y') }}
                @else
                @if ($startMonthNumber == 1)
                @if ($month == 'all' && $year)
                {{ \Carbon\Carbon::now()->setYear($year)->startOfYear()->format('d/m/Y') }}
                - {{ \Carbon\Carbon::now()->setYear($year)->endOfYear()->format('d/m/Y') }}
                @elseif ($month !== 'all')
                {{ \Carbon\Carbon::now()->setYear($year)->setMonth($month + 1)->startOfMonth()->format('d/m/Y') }}
                -
                {{ \Carbon\Carbon::now()->setYear($year)->setMonth($month + 1)->endOfMonth()->format('d/m/Y') }}
                @else
                {{ \Carbon\Carbon::now()->startOfMonth()->format('d/m/Y') }}
                - {{ \Carbon\Carbon::now()->endOfMonth()->format('d/m/Y') }}
                @endif
                @else
                {{ \Carbon\Carbon::create($year, $startMonthNumber, 1)->subYear()->format('d/m/Y') }}
                - {{ \Carbon\Carbon::create($year, $endMonthNumber, 1)->endOfMonth()->format('d/m/Y') }}
                @endif
                @endif
            </span>
        </div>
    </header>

    <div>
        <table style="width:100%;border:none;" cellspacing="0" cellpadding="0">
            <tr style="background-color:#f1f5f9">
                <th style="width: 50%; text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Account
                </th>
                <th
                    style="width: 16.666667%; text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Debit (RM)
                </th>
                <th
                    style="width: 16.666667%; text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Credit (RM)
                </th>
            </tr>

            @php
            $debitTotal = 0.0;
            $creditTotal = 0.0;
            $nodata = true;
            @endphp

            @foreach ($accounts as $account)
            @if ($account->journalItems()->count() > 0)
            @if ($account->isParentAccount())
            @php
            $amount = calculateAmount($account->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType, $customFrom, $customTo);
            @endphp
            @if ($amount > 0 || $amount < 0)
                <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $account->name }}
                </td>
                <td
                    style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($amount > 0)
                    {{ number_format($amount, 2) }}

                    @php $debitTotal += $amount @endphp
                    @else
                    {{ number_format(0, 2) }}
                    @endif
                </td>
                <td
                    style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($amount < 0)
                        {{ number_format(abs($amount), 2) }}

                        @php $creditTotal +=abs($amount) @endphp
                        @else
                        {{ number_format(0, 2) }}
                        @endif
                        </td>
                        </tr>
                        @php $nodata = false @endphp
                        @endif

                        @foreach ($account->subaccounts as $subaccount)
                        @php
                        $subAmount = calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType, $customFrom, $customTo);
                        @endphp
                        @if ($subAmount > 0 || $subAmount < 0)
                            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px; padding-left: 24px;">
                    {{ $subaccount->name }}
                </td>
                <td
                    style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($subAmount > 0)
                    {{ number_format($subAmount, 2) }}

                    @php $debitTotal += $subAmount @endphp
                    @else
                    {{ number_format(0, 2) }}
                    @endif
                </td>
                <td
                    style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($subAmount < 0)
                        {{ number_format(abs($subAmount), 2) }}

                        @php $creditTotal +=abs($subAmount) @endphp
                        @else
                        {{ number_format(0, 2) }}
                        @endif
                        </td>
                        </tr>
                        @php $nodata = false @endphp
                        @endif
                        @endforeach
                        @elseif(!$account->parent_account_id)
                        @php
                        $amount = calculateAmount($account->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType, $customFrom, $customTo);
                        @endphp
                        @if ($amount > 0 || $amount < 0)
                            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $account->name }}
                </td>
                <td
                    style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($amount > 0)
                    {{ number_format($amount, 2) }}

                    @php $debitTotal += $amount @endphp
                    @else
                    {{ number_format(0, 2) }}
                    @endif
                </td>
                <td
                    style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($amount < 0)
                        {{ number_format(abs($amount), 2) }}

                        @php $creditTotal +=abs($amount) @endphp
                        @else
                        {{ number_format(0, 2) }}
                        @endif
                        </td>
                        </tr>
                        @php $nodata = false @endphp
                        @endif
                        @endif
                        @endif
                        @endforeach

                        <br>

                        <tr>
                            <td
                                style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px;border-top: 1px solid #000;border-bottom: 1px solid #000">
                                Total
                            </td>
                            <td
                                style="vertical-align: top;text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px;border-top: 1px solid #000;border-bottom: 1px solid #000">
                                {{ number_format($debitTotal, 2) }}
                            </td>
                            <td
                                style="vertical-align: top;text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px;border-top: 1px solid #000;border-bottom: 1px solid #000">
                                {{ number_format($creditTotal, 2) }}
                            </td>
                        </tr>
        </table>
    </div>
</body>

</html>