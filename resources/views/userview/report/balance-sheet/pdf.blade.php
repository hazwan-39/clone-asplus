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
            <h1 style="text-transform: uppercase;"><b>Balance Sheet</b></h1>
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
                    Non Current Assets
                </td>
            </tr>

            @php
            $totalNonCurrentAssetAmount = 0;
            @endphp

            @foreach ($listNonCurrentAssets as $listAsset)
            @if ($listAsset->isParentAccount())
            @if (calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listAsset->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalNonCurrentAssetAmount += calculateAmount(
            $listAsset->id,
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

            @foreach ($listAsset->subaccounts as $subaccount)
            @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $subaccount->name }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalNonCurrentAssetAmount += calculateAmount(
            $subaccount->id,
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
            @elseif(!$listAsset->parent_account_id)
            @if (calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listAsset->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalNonCurrentAssetAmount += calculateAmount(
            $listAsset->id,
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
                    @if ($totalNonCurrentAssetAmount > 0)
                    {{ number_format($totalNonCurrentAssetAmount, 2) }}
                    @else
                    ({{ number_format(abs($totalNonCurrentAssetAmount), 2) }})
                    @endif
                </td>
            </tr>

            <br>

            {{-- Assets --}}
            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Current Assets
                </td>
            </tr>

            @php
            $totalCurrentAssetAmount = 0;
            @endphp

            @foreach ($listCurrentAssets as $listAsset)
            @if ($listAsset->isParentAccount())
            @if (calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listAsset->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalCurrentAssetAmount += calculateAmount(
            $listAsset->id,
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

            @foreach ($listAsset->subaccounts as $subaccount)
            @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $subaccount->name }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalCurrentAssetAmount += calculateAmount(
            $subaccount->id,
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
            @elseif(!$listAsset->parent_account_id)
            @if (calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listAsset->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listAsset->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            @php
            $totalCurrentAssetAmount += calculateAmount(
            $listAsset->id,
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
                        @if ($totalCurrentAssetAmount > 0)
                        {{ number_format($totalCurrentAssetAmount, 2) }}
                        @else
                        ({{ number_format(abs($totalCurrentAssetAmount), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Total Assets
                </td>
                <td class="double-line"
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px; border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalNonCurrentAssetAmount + $totalCurrentAssetAmount > 0)
                        {{ number_format($totalNonCurrentAssetAmount + $totalCurrentAssetAmount, 2) }}
                        @else
                        ({{ number_format(abs($totalNonCurrentAssetAmount + $totalCurrentAssetAmount), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            <br>

            {{-- Non Current Liabilities --}}
            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Non Current Liabilities
                </td>
            </tr>

            @php
            $totalNonCurrentLiabilitiesAmount = 0;
            @endphp

            @foreach ($listNonCurrentLiabilities as $listLiabilities)
            @if ($listLiabilities->isParentAccount())
            @if (calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listLiabilities->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalNonCurrentLiabilitiesAmount += calculateAmount(
            $listLiabilities->id,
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

            @foreach ($listLiabilities->subaccounts as $subaccount)
            @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $subaccount->name }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalNonCurrentLiabilitiesAmount += calculateAmount(
            $subaccount->id,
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
            @elseif(!$listLiabilities->parent_account_id)
            @if (calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listLiabilities->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalNonCurrentLiabilitiesAmount += calculateAmount(
            $listLiabilities->id,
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
                        @if ($totalNonCurrentLiabilitiesAmount > 0)
                        {{ number_format($totalNonCurrentLiabilitiesAmount, 2) }}
                        @else
                        ({{ number_format(abs($totalNonCurrentLiabilitiesAmount), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            {{-- Liabilities --}}
            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Current Liabilities
                </td>
            </tr>

            @php
            $totalCurrentLiabilitiesAmount = 0;
            @endphp

            @foreach ($listCurrentLiabilities as $listLiabilities)
            @if ($listLiabilities->isParentAccount())
            @if (calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listLiabilities->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalCurrentLiabilitiesAmount += calculateAmount(
            $listLiabilities->id,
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

            @foreach ($listLiabilities->subaccounts as $subaccount)
            @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $subaccount->name }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalCurrentLiabilitiesAmount += calculateAmount(
            $subaccount->id,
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
            @elseif(!$listLiabilities->parent_account_id)
            @if (calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listLiabilities->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listLiabilities->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalCurrentLiabilitiesAmount += calculateAmount(
            $listLiabilities->id,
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
                        @if ($totalCurrentLiabilitiesAmount > 0)
                        {{ number_format($totalCurrentLiabilitiesAmount, 2) }}
                        @else
                        ({{ number_format(abs($totalCurrentLiabilitiesAmount), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Total Liabilities
                </td>
                <td class="double-line"
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px;border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount > 0)
                        {{ number_format($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount, 2) }}
                        @else
                        ({{ number_format(abs($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            <br><br>

            {{-- Equity --}}
            <tr class="">
                <td colspan="2"
                    style="text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Equity
                </td>
            </tr>

            @php
            $totalEquity = 0;
            @endphp

            @if ($calculateAmountRetained !== 0)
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
            $totalEquity += $calculateAmountRetained;
            @endphp
            @endif

            @foreach ($listEquities as $listEquity)
            @if ($listEquity->isParentAccount())
            @if (calculateAmount($listEquity->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listEquity->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listEquity->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listEquity->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listEquity->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalEquity += calculateAmount(
            $listEquity->id,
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

            @foreach ($listEquity->subaccounts as $subaccount)
            @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $subaccount->name }}
                </td>
                <td style="vertical-align: top;text-align:right; padding: 2px 6px">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($subaccount->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalEquity += calculateAmount(
            $subaccount->id,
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
            @elseif(!$listEquity->parent_account_id)
            @if (calculateAmount($listEquity->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) != 0)
            <tr>
                <td style="vertical-align: top;text-align:left; padding: 2px 6px">
                    {{ $listEquity->name }}
                </td>
                <td style="vertical-align: top; text-align:right;padding: 2px 6px">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if (calculateAmount($listEquity->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null) > 0)
                        {{ number_format(calculateAmount($listEquity->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null), 2) }}
                        @else
                        ({{ number_format(abs(calculateAmount($listEquity->id, $year, $month, $startMonthNumber, $endMonthNumber, $dateRangeType ?? 'month', $customFrom ?? null, $customTo ?? null)), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
            @php
            $totalEquity += calculateAmount(
            $listEquity->id,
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
                        @if ($totalEquity > 0)
                        {{ number_format($totalEquity, 2) }}
                        @else
                        ({{ number_format(abs($totalEquity), 2) }})
                        @endif
                    </div>
                </td>
            </tr>

            <tr>
                <td
                    style="vertical-align: top;text-align: left;font-weight: bold;text-transform: uppercase;padding: 6px 6px">
                    Total Liabitilites + Equity
                </td>
                <td class="double-line"
                    style="vertical-align: top; text-align: right; font-weight: bold; text-transform: uppercase; padding: 6px 6px; border-top: 1px solid #000;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="currency-label-2" style="float: left;">RM</span>
                        @if ($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount + $totalEquity > 0)
                        {{ number_format($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount + $totalEquity, 2) }}
                        @else
                        ({{ number_format(abs($totalNonCurrentLiabilitiesAmount + $totalCurrentLiabilitiesAmount + $totalEquity), 2) }})
                        @endif
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>