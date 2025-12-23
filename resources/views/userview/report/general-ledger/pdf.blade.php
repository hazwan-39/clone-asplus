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
    function calculateAmount($value, $year, $month = 'all', $startMonthNumber, $endMonthNumber)
    {
    $netValue = 0;

    $dateFrom = Carbon::create($year, $startMonthNumber, 1)->subYear()->startOfDay();
    $dateTo = Carbon::create($year, $endMonthNumber, 1)->endOfMonth()->endOfDay();

    if ($startMonthNumber == 1) {
    if ($month == 'all') {
    // Set the year and month if a specific month is provided
    $dateFrom = Carbon::now()->setYear($year)->startOfYear();
    $dateTo = Carbon::now()->setYear($year)->endOfYear();
    } else {
    // Set the start of the year if 'all' is provided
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

    $journalItem = \App\Models\JournalEntryItem::where('account_id', $value)
    ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo, $month) {
    $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])->where(function ($query) {
    $query->where('status', 'complete')->orWhereNull('status');
    });

    if ($month == 'all') {
    $innerSubquery->where('is_carry_monthly', 'no');
    }
    })
    ->get();

    foreach ($journalItem as $item) {
    if ($item->journalEntry->status !== 'draft' || $item->journalEntry->status == null) {
    if (
    $item->account->accountType->id == 3 ||
    $item->account->accountType->id == 4 ||
    $item->account->accountType->id == 5
    ) {
    $netValue += $item->credit_amount - $item->debit_amount;
    } else {
    $netValue += $item->debit_amount - $item->credit_amount;
    }
    }
    }

    return $netValue;
    }
    @endphp

    <header>
        <div style="text-align: center;font-weight: bold;">
            <h1 style="text-transform: uppercase;"><b>General Ledger</b></h1>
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
                <th style="width: 15%; text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Date
                </th>
                <th style="width: 15%; text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Ref No.
                </th>
                <th style="width: 15%; text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Contact
                </th>
                <th style="width: 50%; text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Description
                </th>
                <th
                    style="width: 15%; text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Debit (RM)
                </th>
                <th
                    style="width: 15%; text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Credit (RM)
                </th>
                <th
                    style="width: 15%; text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Balance (RM)
                </th>
            </tr>

            <br>

            @foreach ($accounts as $account)
            @php
            $debitTotal = 0.0;
            $creditTotal = 0.0;
            $balance = 0.0;
            @endphp
            @if (
            $account->journalItems->count() > 0 &&
            ($account->totalJournalItemsDebit($year, $month) !== 0 ||
            $account->totalJournalItemsCredit($year, $month) !== 0))
            @php
            $openBalanceComplete = false;
            @endphp

            @foreach ($account->journalItems as $journalItem)
            @if (
            ($journalItem->is_openbalance == '1' &&
            $journalItem->status == 'complete' &&
            ($journalItem->debit_amount > 0 || $journalItem->credit_amount > 0)) ||
            $journalItem->is_openbalance == '0')
            @php
            $openBalanceComplete = true;
            @endphp
            @endif
            @endforeach

            @if ($openBalanceComplete)
            <tr style="background-color:#c6c8cb">
                <th colspan="7" style="width: 50%; text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    {{ $account->name }}
                </th>
            </tr>
            @endif

            @foreach ($account->journalItems as $journalItem)
            @if (
            $journalItem->is_openbalance == '1' &&
            $journalItem->status == 'complete' &&
            ($journalItem->debit_amount > 0 || $journalItem->credit_amount > 0))
            @php
            $balance += $journalItem->debit_amount - $journalItem->credit_amount;

            $debitTotal += $journalItem->debit_amount;
            $creditTotal += $journalItem->credit_amount;
            @endphp

            <tr>
                <td colspan="3" style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ \Carbon\Carbon::parse($journalItem->journalEntry->date)->format('d-m-Y') }}
                </td>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $journalItem->description }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($journalItem->debit_amount > 0)
                    {{ number_format($journalItem->debit_amount, 2) }}
                    @elseif ($journalItem->debit_amount < 0)
                        ({{ number_format(abs($journalItem->debit_amount), 2) }})
                        @endif
                        </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($journalItem->credit_amount > 0)
                    {{ number_format($journalItem->credit_amount, 2) }}
                    @elseif ($journalItem->credit_amount < 0)
                        ({{ number_format(abs($journalItem->credit_amount), 2) }})
                        @endif
                        </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($balance > 0)
                    {{ number_format($balance, 2) }}
                    @else
                    ({{ number_format(abs($balance), 2) }})
                    @endif
                </td>
            </tr>
            @elseif ($journalItem->is_openbalance == '0')
            @php
            $balance += $journalItem->debit_amount - $journalItem->credit_amount;

            $debitTotal += $journalItem->debit_amount;
            $creditTotal += $journalItem->credit_amount;
            @endphp

            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ \Carbon\Carbon::parse($journalItem->journalEntry->date)->format('d-m-Y') }}
                </td>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $journalItem->journalEntry->reference_number }}
                </td>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $journalItem->contact_id ? $journalItem->contact->company_name : '' }}
                </td>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $journalItem->description }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($journalItem->debit_amount > 0)
                    {{ number_format($journalItem->debit_amount, 2) }}
                    @elseif ($journalItem->debit_amount < 0)
                        ({{ number_format(abs($journalItem->debit_amount), 2) }})
                        @endif
                        </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($journalItem->credit_amount > 0)
                    {{ number_format($journalItem->credit_amount, 2) }}
                    @elseif ($journalItem->credit_amount < 0)
                        ({{ number_format(abs($journalItem->credit_amount), 2) }})
                        @endif
                        </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    @if ($balance > 0)
                    {{ number_format($balance, 2) }}
                    @else
                    ({{ number_format(abs($balance), 2) }})
                    @endif
                </td>
            </tr>
            @endif
            @endforeach

            @if ($debitTotal > 0 || $creditTotal > 0)
            <tr>
                <td colspan="4" style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px;">
                    Total
                </td>
                <td style="vertical-align: top;text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px;">
                    {{ number_format($debitTotal, 2) }}
                </td>
                <td style="vertical-align: top;text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px;">
                    {{ number_format($creditTotal, 2) }}
                </td>
                <td style="vertical-align: top;text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px;">
                </td>
            </tr>
            @endif

            <br>
            @endif
            @endforeach


        </table>
    </div>
</body>

</html>