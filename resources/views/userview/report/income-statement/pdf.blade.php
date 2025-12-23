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
    if ($item->account->accountType->id == 6 || $item->account->accountType->id == 7) {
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
            <h1 style="text-transform: uppercase;"><b>Income Statement</b></h1>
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
                    Income
                </td>
            </tr>

            @php
            $totalIncome = 0;
            @endphp

            @foreach ($listIncomes as $listIncome)
            @if ($listIncome->isParentAccount())
            @if (calculateAmount($listIncome->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listIncome->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listIncome->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($listIncome->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listIncome->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalIncome += calculateAmount(
            $listIncome->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif

            @foreach ($listIncome->subaccounts as $subaccount)
            @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $subaccount->name }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalIncome += calculateAmount(
            $subaccount->i,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endforeach
            @elseif(!$listIncome->parent_account_id)
            @if (calculateAmount($listIncome->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listIncome->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listIncome->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($listIncome->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listIncome->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalIncome += calculateAmount(
            $listIncome->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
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
                    @if ($totalIncome > 0)
                    {{ number_format($totalIncome, 2) }}
                    @else
                    ({{ number_format(abs($totalIncome), 2) }})
                    @endif
                </td>
            </tr>

            <br>

            {{-- Cost of sales --}}
            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Less: Cost of sales
                </td>
            </tr>

            @php
            $totalCostOfSale = 0;
            @endphp

            @foreach ($listCostOfSales as $listCostOfSale)
            @if ($listCostOfSale->isParentAccount())
            @if (calculateAmount($listCostOfSale->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listCostOfSale->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listCostOfSale->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($listCostOfSale->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listCostOfSale->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalCostOfSale += calculateAmount(
            $listCostOfSale->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif

            @foreach ($listCostOfSale->subaccounts as $subaccount)
            @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $subaccount->name }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalCostOfSale += calculateAmount(
            $subaccount->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endforeach
            @elseif(!$listCostOfSale->parent_account_id)
            @if (calculateAmount($listCostOfSale->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listCostOfSale->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listCostOfSale->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($listCostOfSale->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listCostOfSale->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            @php
            $totalCostOfSale += calculateAmount(
            $listCostOfSale->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endif
            @endforeach

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 15px">
                    Total
                </td>
                <td
                    style="vertical-align: top;text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px;border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalCostOfSale > 0)
                        {{ number_format($totalCostOfSale, 2) }}
                        @else
                        ({{ number_format(abs($totalCostOfSale), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Gross Profit
                </td>
                <td class="double-line"
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px; border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalIncome - $totalCostOfSale > 0)
                        {{ number_format($totalIncome - $totalCostOfSale, 2) }}
                        @else
                        ({{ number_format(abs($totalIncome - $totalCostOfSale), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            <br>

            {{-- Other income --}}
            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Other income
                </td>
            </tr>

            @php
            $totalOtherIncome = 0;
            @endphp

            @foreach ($listOtherIncomes as $listOtherIncome)
            @if ($listOtherIncome->isParentAccount())
            @if (calculateAmount($listOtherIncome->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listOtherIncome->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listOtherIncome->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($listOtherIncome->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listOtherIncome->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalOtherIncome += calculateAmount(
            $listOtherIncome->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif

            @foreach ($listOtherIncome->subaccounts as $subaccount)
            @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $subaccount->name }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalOtherIncome += calculateAmount(
            $subaccount->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endforeach
            @elseif(!$listOtherIncome->parent_account_id)
            @if (calculateAmount($listOtherIncome->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listOtherIncome->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listOtherIncome->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($listOtherIncome->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listOtherIncome->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalOtherIncome += calculateAmount(
            $listOtherIncome->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endif
            @endforeach

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 15px">
                    Total
                </td>
                <td
                    style="vertical-align: top;text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px;border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalOtherIncome > 0)
                        {{ number_format($totalOtherIncome, 2) }}
                        @else
                        ({{ number_format(abs($totalOtherIncome), 2) }})
                        @endif
                    </div>
                </td>
            </tr>


            <br>

            {{-- Expenses --}}
            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    LESS: EXPENSES
                </td>
            </tr>

            @php
            $totalExpenses = 0;
            @endphp

            @foreach ($listExpenses as $listExpense)
            @if ($listExpense->isParentAccount())
            @if (calculateAmount($listExpense->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listExpense->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listExpense->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($listExpense->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listExpense->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalExpenses += calculateAmount(
            $listExpense->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif

            @foreach ($listExpense->subaccounts as $subaccount)
            @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $subaccount->name }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalExpenses += calculateAmount(
            $subaccount->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endforeach
            @elseif(!$listExpense->parent_account_id)
            @if (calculateAmount($listExpense->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listExpense->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listExpense->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($listExpense->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listExpense->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalExpenses += calculateAmount(
            $listExpense->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endif
            @endforeach

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 15px">
                    Total
                </td>
                <td
                    style="vertical-align: top;text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px;border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalExpenses > 0)
                        {{ number_format($totalExpenses, 2) }}
                        @else
                        ({{ number_format(abs($totalExpenses), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            @php
            $totalProfitBefTax = ($totalIncome + $totalOtherIncome) - $totalCostOfSale - $totalExpenses;
            @endphp

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Profit before tax
                </td>
                <td
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px; border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalProfitBefTax > 0)
                        {{ number_format($totalProfitBefTax, 2) }}
                        @else
                        ({{ number_format(abs($totalProfitBefTax), 2) }})
                        @endif
                    </div>
                </td>
            </tr>


            <br>

            {{-- Taxation --}}
            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Taxation
                </td>
            </tr>

            @php
            $totalTaxation = 0;
            @endphp

            @foreach ($listTaxations as $listTaxation)
            @if ($listTaxation->isParentAccount())
            @if (calculateAmount($listTaxation->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listTaxation->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listTaxation->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($listTaxation->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listTaxation->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalTaxation += calculateAmount(
            $listTaxation->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif

            @foreach ($listTaxation->subaccounts as $subaccount)
            @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $subaccount->name }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalTaxation += calculateAmount(
            $subaccount->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endforeach
            @elseif(!$listTaxation->parent_account_id)
            @if (calculateAmount($listTaxation->id, $year, $month, $startMonthNumber, $endMonthNumber) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listTaxation->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listTaxation->id, $year, $month, $startMonthNumber, $endMonthNumber) > 0)
                        {{ number_format(calculateAmount($listTaxation->id, $year, $month, $startMonthNumber, $endMonthNumber), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listTaxation->id, $year, $month, $startMonthNumber, $endMonthNumber)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalTaxation += calculateAmount(
            $listTaxation->id,
            $year,
            $month,
            $startMonthNumber,
            $endMonthNumber,
            );
            @endphp
            @endif
            @endif
            @endforeach

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 15px">
                    Total
                </td>
                <td
                    style="vertical-align: top;text-align: right;font-weight: bold;text-transform: uppercase;padding: 6px 6px;border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalTaxation > 0)
                        {{ number_format($totalTaxation, 2) }}
                        @else
                        ({{ number_format(abs($totalTaxation), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            @php
            $totalNetProfit = ($totalIncome + $totalOtherIncome) - $totalCostOfSale - $totalExpenses - $totalTaxation;
            @endphp

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Net Profit/Loss
                </td>
                <td class="double-line"
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px; border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalNetProfit > 0)
                        {{ number_format($totalNetProfit, 2) }}
                        @else
                        ({{ number_format(abs($totalNetProfit), 2) }})
                        @endif
                    </div>
                </td>

            </tr>
        </table>
    </div>
</body>

</html>