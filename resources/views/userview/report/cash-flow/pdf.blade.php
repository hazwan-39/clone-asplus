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

    function calculateAmount($value, $year, $month = 'all', $startMonthNumber, $endMonthNumber, $name = null, $dateRangeType = 'month', $customFrom = null, $customTo = null)
    {
    $netValue = 0;

    if ($dateRangeType === 'custom' && $customFrom && $customTo) {
    $dateFrom = Carbon::parse($customFrom)->startOfDay();
    $dateTo = Carbon::parse($customTo)->endOfDay();
    } else {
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
    }

    $journalItem = \App\Models\JournalEntryItem::where('account_id', $value)
    ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo, $name, $month, $dateRangeType) {
    $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])->where(function ($query) {
    $query
    ->where('status', 'complete')
    ->orWhereNull('status')
    ->where('description', 'not like', '%Carry Forward%');
    });

    if ($dateRangeType === 'month' && $month == 'all') {
    $innerSubquery->where('is_carry_monthly', 'no');
    }

    if ($name == 'Share Capital') {
    $innerSubquery->where('description', 'not like', '%Carry Forward%');
    }
    })
    ->get();

    foreach ($journalItem as $item) {
    if ($item->account->accountType->id == 6 || $item->account->accountType->id == 7) {
    $netValue += $item->credit_amount;
    } else {
    $netValue += $item->debit_amount - $item->credit_amount;
    }
    }

    $netValue = $netValue > 0 ? -$netValue : abs($netValue);

    return $netValue;
    }

    function calculateAmountNonCash($value, $year, $month = 'all', $startMonthNumber, $endMonthNumber, $dateRangeType = 'month', $customFrom = null, $customTo = null)
    {
    $netValue = 0;

    if ($dateRangeType === 'custom' && $customFrom && $customTo) {
    $dateFrom = Carbon::parse($customFrom)->startOfDay();
    $dateTo = Carbon::parse($customTo)->endOfDay();
    } else {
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
    }

    $journalItem = \App\Models\JournalEntryItem::where('account_id', $value)
    ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo, $month, $dateRangeType) {
    $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])->where(function ($query) {
    $query->where('status', 'complete')->orWhereNull('status');
    });

    if ($dateRangeType === 'month' && $month == 'all') {
    $innerSubquery->where('is_carry_monthly', 'no');
    }
    })
    ->get();

    foreach ($journalItem as $item) {
    if ($item->account->accountType->id == 6 || $item->account->accountType->id == 7) {
    $netValue += $item->credit_amount;
    } else {
    $netValue += $item->debit_amount - $item->credit_amount;
    }
    }

    return $netValue;
    }

    function calculateAmountOperating($value, $year, $month = 'all', $startMonthNumber, $endMonthNumber)
    {
    $netValue = 0;
    $netValueLastYear = 0;

    $dateFrom = Carbon::create($year, $startMonthNumber, 1)->subYear()->startOfDay();
    $dateTo = Carbon::create($year, $endMonthNumber, 1)->endOfMonth()->endOfDay();
    $dateFromLastYear = Carbon::create($year, $startMonthNumber, 1)->subYear(2)->startOfDay();
    $dateToLastYear = Carbon::create($year, $endMonthNumber, 1)->subYear()->endOfMonth()->endOfDay();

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

    $dateFromLastYear = Carbon::now()->setYear($year)->subYear()->startOfYear();
    $dateToLastYear = Carbon::now()->setYear($year)->subYear()->endOfYear();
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

    $journalItemLastYear = \App\Models\JournalEntryItem::where('account_id', $value)
    ->whereHas('journalEntry', function ($innerSubquery) use ($dateFromLastYear, $dateToLastYear, $month) {
    $innerSubquery
    ->whereBetween('date', [$dateFromLastYear, $dateToLastYear])
    ->where(function ($query) {
    $query->where('status', 'complete')->orWhereNull('status');
    });

    if ($month == 'all') {
    $innerSubquery->where('is_carry_monthly', 'no');
    }
    })
    ->get();

    foreach ($journalItem as $item) {
    $netValue += $item->debit_amount - $item->credit_amount;
    }

    foreach ($journalItemLastYear as $item) {
    $netValueLastYear += $item->debit_amount - $item->credit_amount;
    }

    $total = abs($netValueLastYear) - abs($netValue);

    return $total;
    }

    function calculateAmountOperatingReceiveable($value, $year, $month = 'all', $startMonthNumber, $endMonthNumber)
    {
    $netValue = 0;
    $netValueLastYear = 0;

    $dateFrom = Carbon::create($year, $startMonthNumber, 1)->subYear()->startOfDay();
    $dateTo = Carbon::create($year, $endMonthNumber, 1)->endOfMonth()->endOfDay();
    $dateFromLastYear = Carbon::create($year, $startMonthNumber, 1)->subYear(2)->startOfDay();
    $dateToLastYear = Carbon::create($year, $endMonthNumber, 1)->subYear()->endOfMonth()->endOfDay();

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

    $dateFromLastYear = Carbon::now()->setYear($year)->subYear()->startOfYear();
    $dateToLastYear = Carbon::now()->setYear($year)->subYear()->endOfYear();
    }

    $journalItemCurrents = \App\Models\JournalEntryItem::whereHas('account', function ($innerSubquery2) {
    $innerSubquery2->where('admin_name', 'Trade Receivables');
    })
    ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo, $month) {
    $innerSubquery
    ->whereBetween('date', [$dateFrom, $dateTo])
    ->where('is_carry_forward', 'no')
    ->where(function ($query) {
    $query->where('status', 'complete')->orWhereNull('status');
    });

    if ($month == 'all') {
    $innerSubquery->where('is_carry_monthly', 'no');
    }
    })
    ->get();

    foreach ($journalItemCurrents as $journalItemCurrent) {
    $netValue += $journalItemCurrent->debit_amount - $journalItemCurrent->credit_amount;
    }

    $journalItemLasts = \App\Models\JournalEntryItem::whereHas('account', function ($innerSubquery2) {
    $innerSubquery2->where('admin_name', 'Trade Receivables');
    })
    ->whereHas('journalEntry', function ($innerSubquery) use ($dateFromLastYear, $dateToLastYear) {
    $innerSubquery
    ->whereBetween('date', [$dateFromLastYear, $dateToLastYear])
    ->where('is_carry_forward', 'yes');
    })
    ->get();

    foreach ($journalItemLasts as $journalItemLast) {
    $netValue += $journalItemLast->debit_amount - $journalItemLast->credit_amount;
    }

    $total = abs($netValueLastYear) - abs($netValue);

    return $total;
    }

    function calculateAmountOperatingPayable($value, $year, $month = 'all', $startMonthNumber, $endMonthNumber)
    {
    $netValue = 0;
    $netValueLastYear = 0;

    $netValue = 0;
    $netValueLastYear = 0;

    $dateFrom = Carbon::create($year, $startMonthNumber, 1)->subYear()->startOfDay();
    $dateTo = Carbon::create($year, $endMonthNumber, 1)->endOfMonth()->endOfDay();
    $dateFromLastYear = Carbon::create($year, $startMonthNumber, 1)->subYear(2)->startOfDay();
    $dateToLastYear = Carbon::create($year, $endMonthNumber, 1)->subYear()->endOfMonth()->endOfDay();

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

    $dateFromLastYear = Carbon::now()->setYear($year)->subYear()->startOfYear();
    $dateToLastYear = Carbon::now()->setYear($year)->subYear()->endOfYear();
    }

    $journalItemCurrents = \App\Models\JournalEntryItem::where('account_id', $value)
    ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo, $month) {
    $innerSubquery
    ->whereBetween('date', [$dateFrom, $dateTo])
    ->where('is_carry_forward', 'no')
    ->where(function ($query) {
    $query->where('status', 'complete')->orWhereNull('status');
    });

    if ($month == 'all') {
    $innerSubquery->where('is_carry_monthly', 'no');
    }
    })
    ->get();

    foreach ($journalItemCurrents as $journalItemCurrent) {
    $netValue += $journalItemCurrent->debit_amount - $journalItemCurrent->credit_amount;
    }

    $journalItemLasts = \App\Models\JournalEntryItem::where('account_id', $value)
    ->whereHas('journalEntry', function ($innerSubquery) use ($dateFromLastYear, $dateToLastYear, $month) {
    $innerSubquery
    ->whereBetween('date', [$dateFromLastYear, $dateToLastYear])
    ->where('is_carry_forward', 'yes');
    })
    ->get();

    foreach ($journalItemLasts as $journalItemLast) {
    $netValue += $journalItemLast->debit_amount - $journalItemLast->credit_amount;
    }

    $total = abs($netValue) - abs($netValueLastYear);

    return $total;
    }

    function calculateAmountStart($value, $year, $month = 'all', $startMonthNumber, $endMonthNumber)
    {
    $netValue = 0;

    $dateFrom = Carbon::create($year, $startMonthNumber, 1)->subYear(2)->startOfDay();
    $dateTo = Carbon::create($year, $endMonthNumber, 1)->subYear()->endOfMonth()->endOfDay();

    if ($startMonthNumber == 1) {
    if ($month == 'all') {
    // Set the year and month if a specific month is provided
    $dateFrom = Carbon::now()->setYear($year)->subYear()->startOfYear();
    $dateTo = Carbon::now()->setYear($year)->subYear()->endOfYear();
    } else {
    // Set the start of the year if 'all' is provided
    $dateFrom = Carbon::now()
    ->setYear($year)
    ->subYear()
    ->setMonth($month + 1)
    ->startOfMonth();
    $dateTo = Carbon::now()
    ->setYear($year)
    ->subYear()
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
    if ($item->account->accountType->id == 6 || $item->account->accountType->id == 7) {
    $netValue += $item->credit_amount;
    } else {
    $netValue += $item->debit_amount - $item->credit_amount;
    }
    }

    return $netValue;
    }

    function calculateAmountCashEnd($value, $year, $month = 'all', $startMonthNumber, $endMonthNumber, $dateRangeType = 'month', $customFrom = null, $customTo = null)
    {
    $netValue = 0;

    if ($dateRangeType === 'custom' && $customFrom && $customTo) {
    $dateFrom = Carbon::parse($customFrom)->startOfDay();
    $dateTo = Carbon::parse($customTo)->endOfDay();
    } else {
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
    }

    $journalItem = \App\Models\JournalEntryItem::where('account_id', $value)
    ->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo, $month, $dateRangeType) {
    $innerSubquery->whereBetween('date', [$dateFrom, $dateTo])->where(function ($query) {
    $query->where('status', 'complete')->orWhereNull('status');
    });

    if ($dateRangeType === 'month' && $month == 'all') {
    $innerSubquery->where('is_carry_monthly', 'no');
    }
    })
    ->get();

    foreach ($journalItem as $item) {
    if ($item->account->accountType->id == 6 || $item->account->accountType->id == 7) {
    // $item->account->accountType->id == 6 || $item->account->accountType->id == 7 || $item->account->accountType->id == 3 || $item->account->accountType->id == 4 || $item->account->accountType->id == 5 ) {
    $netValue += $item->credit_amount;
    } else {
    $netValue += $item->debit_amount - $item->credit_amount;
    }
    }

    return $netValue;
    }
    @endphp

    <header>
        <div style="text-align: center;font-weight: bold;">
            <h1 style="text-transform: uppercase;"><b>Cash Flow Statement</b></h1>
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
        <table class="table table-bordered2" style="width:100%;">
            <tr style="background-color:#f1f5f9">
                <th colspan="2" style="text-align: right;padding: 6px 6px">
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
                </th>
            </tr>

            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    OPERATING ACTIVITIES
                </td>
            </tr>

            @php
            $totalNonCashOperating = 0;
            @endphp

            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    Profit before tax
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <span class="currency-label-2" style="float: left;">RM</span>
                    @if ($calculateCurrentYearEarning > 0)
                    {{ number_format($calculateCurrentYearEarning, 2) }}
                    @else
                    ({{ number_format(abs($calculateCurrentYearEarning), 2) }})
                    @endif
                </td>
            </tr>


            @php
            $totalNonCashOperating += $calculateCurrentYearEarning;
            @endphp

            <br>

            <tr class="">
                <td colspan="2" style="text-align: left;padding: 6px 6px">
                    Adjustments for:
                </td>
            </tr>

            @foreach ($listNonCashOperatings as $listNonCashOperating)
            @if (calculateAmountNonCash($listNonCashOperating->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listNonCashOperating->name }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmountNonCash($listNonCashOperating->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmountNonCash($listNonCashOperating->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmountNonCash($listNonCashOperating->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalNonCashOperating += calculateAmountNonCash(
            $listNonCashOperating->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            $dateRangeType ?? 'month',
            $customFrom ?? null,
            $customTo ?? null,
            );
            @endphp
            @endif
            @endforeach

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Operating profit before working capital changes
                </td>
                <td
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px; border-top: 1px solid #000;">
                    <span class="currency-label-2" style="float: left;">RM</span>
                    @if ($totalNonCashOperating > 0)
                    {{ number_format($totalNonCashOperating, 2) }}
                    @else
                    ({{ number_format(abs($totalNonCashOperating), 2) }})
                    @endif
                </td>
            </tr>

            <br>

            <tr class="">
                <td colspan="2" style="text-align: left;padding: 6px 6px">
                    Changes ni working capital:
                </td>
            </tr>

            @php
            $totalOperating = 0; // Initialize the total amount variable.
            @endphp

            @foreach ($listOperatings as $listOperating)
            @if ($listOperating->admin_name !== 'Trade Receivables' && $listOperating->admin_name !== 'Trade Payables')
            @if (calculateAmountOperating($listOperating->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listOperating->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmountOperating($listOperating->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmountOperating($listOperating->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmountOperating($listOperating->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalOperating += calculateAmountOperating(
            $listOperating->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @elseif ($listOperating->admin_name == 'Trade Receivables')
            @if (calculateAmountOperatingReceiveable($listOperating->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listOperating->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmountOperatingReceiveable($listOperating->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmountOperatingReceiveable($listOperating->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmountOperatingReceiveable($listOperating->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalOperating += calculateAmountOperatingReceiveable(
            $listOperating->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endif
            @endforeach

            @foreach ($listPayableOperatings as $listPayableOperating)
            @if (calculateAmountOperatingPayable($listPayableOperating->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listPayableOperating->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmountOperatingPayable($listPayableOperating->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmountOperatingPayable($listPayableOperating->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmountOperatingPayable($listPayableOperating->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalOperating += calculateAmountOperatingPayable(
            $listPayableOperating->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endforeach

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Cash generated from operations
                </td>
                <td
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px; border-top: 1px solid #000;">
                    <span class="currency-label-2" style="float: left;">RM</span>
                    @if ($totalNonCashOperating + $totalOperating > 0)
                    {{ number_format($totalNonCashOperating + $totalOperating, 2) }}
                    @else
                    ({{ number_format(abs($totalNonCashOperating + $totalOperating), 2) }})
                    @endif
                </td>
            </tr>

            <br>

            @php
            $totalTaxOperating = 0; // Initialize the total amount variable.
            @endphp

            @foreach ($listTaxOperatings as $listTaxOperating)
            @if (calculateAmount($listTaxOperating->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listTaxOperating->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listTaxOperating->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listTaxOperating->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listTaxOperating->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalOperating += calculateAmount(
            $listTaxOperating->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            null,
            $dateRangeType ?? 'month',
            $customFrom ?? null,
            $customTo ?? null,
            );
            @endphp
            @endif
            @endforeach

            @php
            $totalAllOperating = $totalNonCashOperating + $totalOperating + $totalTaxOperating;
            @endphp

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 15px">
                    Total
                </td>
                <td
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px; border-top: 1px solid #000;">
                    <span class="currency-label-2" style="float: left;">RM</span>
                    @if ($totalAllOperating > 0)
                    {{ number_format($totalAllOperating, 2) }}
                    @else
                    ({{ number_format(abs($totalAllOperating), 2) }})
                    @endif
                </td>
            </tr>

            <br>

            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    INVESTING ACTIVITIES
                </td>
            </tr>

            @php
            $totalInvesting = 0; // Initialize the total amount variable.
            @endphp

            @foreach ($listInvestings as $listInvesting)
            @if (calculateAmount($listInvesting->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listInvesting->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listInvesting->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listInvesting->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listInvesting->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalInvesting += calculateAmount(
            $listInvesting->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            null,
            $dateRangeType ?? 'month',
            $customFrom ?? null,
            $customTo ?? null,
            );
            @endphp
            @endif
            @endforeach

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 15px">
                    Total
                </td>
                <td
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px; border-top: 1px solid #000;">
                    <span class="currency-label-2" style="float: left;">RM</span>
                    @if ($totalInvesting > 0)
                    {{ number_format($totalInvesting, 2) }}
                    @else
                    ({{ number_format(abs($totalInvesting), 2) }})
                    @endif
                </td>
            </tr>

            <br>

            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    FINANCING ACTIVITIES
                </td>
            </tr>

            @php
            $totalFinance = 0; // Initialize the total amount variable.
            @endphp

            @if ($calculateAmountRetained != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    Retained Earning
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($calculateAmountRetained > 0)
                        {{ number_format($calculateAmountRetained, 2) }}
                        @else
                        ({{ number_format(abs($calculateAmountRetained), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalFinance += $calculateAmountRetained;
            @endphp
            @endif

            @foreach ($listFinancings as $listFinancing)
            @if (calculateAmount($listFinancing->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listFinancing->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listFinancing->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listFinancing->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listFinancing->id, $year, $month, $startMonthNumber, $endMonthNumber, null, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalFinance += calculateAmount(
            $listFinancing->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            null,
            $dateRangeType ?? 'month',
            $customFrom ?? null,
            $customTo ?? null,
            );
            @endphp
            @endif
            @endforeach

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 15px">
                    Total
                </td>
                <td
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px; border-top: 1px solid #000;">
                    <span class="currency-label-2" style="float: left;">RM</span>
                    @if ($totalFinance > 0)
                    {{ number_format($totalFinance, 2) }}
                    @else
                    ({{ number_format(abs($totalFinance), 2) }})
                    @endif
                </td>
            </tr>

            <br>

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    NET CASH INCREASE/DECREASE FOR PERIOD
                </td>
                <td class="double-line"
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px;border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalAllOperating + $totalInvesting + $totalFinance > 0)
                        {{ number_format($totalAllOperating + $totalInvesting + $totalFinance, 2) }}
                        @else
                        ({{ number_format(abs($totalAllOperating + $totalInvesting + $totalFinance), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            <br>

            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    CASH AT START OF PERIOD
                </td>
            </tr>

            @php
            $totalCashStart = 0; // Initialize the total amount variable.
            @endphp

            @foreach ($listCashStarts as $listCashStart)
            @if (calculateAmountStart($listCashStart->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listCashStart->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmountStart($listCashStart->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmountStart($listCashStart->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmountStart($listCashStart->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalCashStart += calculateAmountStart(
            $listCashStart->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endforeach

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 15px">
                    Total
                </td>
                <td class="double-line"
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px;border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalCashStart > 0)
                        {{ number_format($totalCashStart, 2) }}
                        @else
                        ({{ number_format(abs($totalCashStart), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            <br>

            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    CASH AT END OF PERIOD
                </td>
            </tr>

            @php
            $totalCashEnd = 0; // Initialize the total amount variable.
            @endphp

            @foreach ($listCashEnds as $listCashEnd)
            @if (calculateAmountCashEnd($listCashEnd->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listCashEnd->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmountCashEnd($listCashEnd->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmountCashEnd($listCashEnd->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmountCashEnd($listCashEnd->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalCashEnd += calculateAmountCashEnd(
            $listCashEnd->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            $dateRangeType ?? 'month',
            $customFrom ?? null,
            $customTo ?? null,
            );
            @endphp
            @endif
            @endforeach

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 15px">
                    Total
                </td>
                <td class="double-line"
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px;border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalCashEnd > 0)
                        {{ number_format($totalCashEnd, 2) }}
                        @else
                        ({{ number_format(abs($totalCashEnd), 2) }})
                        @endif
                    </div>
                </td>
            </tr>


        </table>
    </div>
</body>

</html>