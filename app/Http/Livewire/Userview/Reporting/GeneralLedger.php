<?php

namespace App\Http\Livewire\Userview\Reporting;

use App\Models\Account;
use App\Models\AccountType;
use App\Models\Company;
use App\Models\JournalEntryItem;
use App\Models\JournalEntry;
use App\Models\RecalculateData;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;

class GeneralLedger extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';
    public $from, $to, $search;
    public array $listsForFields = [];

    public $year, $month = 'all';
    public $listMonthly = [], $listYearly = [];

    public $dateRangeType = 'month';
    public $customFrom = null;
    public $customTo = null;

    public $searchDescription, $searchAccount, $account_name_selected;

    public $isOpenDropdown = false;

    public $readyToLoad = false;
    public $startMonthNumber, $endMonthNumber, $recalculate_data;
    public $page = 1; // Track page for Livewire pagination

    // Cache for Retained Earnings calculations to prevent infinite loops
    protected $retainedEarningsCache = [];
    protected $cachedYear = null;

    // Add page to query string so Livewire tracks it
    protected $queryString = [
        'page' => ['except' => 1],
    ];

    public function mount()
    {
        $this->listMonthly = [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ];

        $company = Company::find(auth()->user()->company_id);

        $startMonth = Carbon::createFromFormat('F', $company->financial_start);
        $this->startMonthNumber = $startMonth->month;

        $endMonth = Carbon::createFromFormat('F', $company->financial_end);
        $this->endMonthNumber = $endMonth->month;

        $oldestDate = JournalEntry::where('team_id', auth()->user()->company_id)
            ->min('date');

        $newestDate = JournalEntry::where('team_id', auth()->user()->company_id)
            ->max('date');

        $currentYear = Carbon::now()->year;

        $currentMonth = Carbon::now()->month;

        // $this->listYearly[] = Carbon::parse($oldestDate)->year;


        $afterFinancialEndMonth = $currentMonth > $this->endMonthNumber;

        // if ($afterFinancialEndMonth) {
        //     $this->listYearly[] = $currentYear;
        // }

        for ($year = Carbon::parse($oldestDate)->year; $year <= Carbon::parse($newestDate)->year; $year++) {
            $this->listYearly[] = $year;
        }

        sort($this->listYearly);

        $this->year = end($this->listYearly);

        // Initialize page from query string if present (Livewire query string binding handles this)
        // But ensure it's set to 1 if not present
        if (!isset($this->page) || $this->page < 1) {
            $this->page = 1;
        }

        $this->initListsForFields();
    }

    public function resetSearch()
    {
        $this->reset('search', 'month', 'searchDescription', 'dateRangeType', 'customFrom', 'customTo');
        $this->year = end($this->listYearly);
        $this->resetPage();
        $this->loadPosts();
    }

    protected function getDateRange()
    {
        if ($this->dateRangeType === 'custom' && $this->customFrom && $this->customTo) {
            return [
                Carbon::parse($this->customFrom)->startOfDay(),
                Carbon::parse($this->customTo)->endOfDay()
            ];
        }

        // Existing year/month logic
        $dateFrom = Carbon::create($this->year, $this->startMonthNumber, 1)->subYear()->startOfDay();
        $dateTo = Carbon::create($this->year, $this->endMonthNumber, 1)->endOfMonth()->endOfDay();

        if ($this->startMonthNumber == 1) {
            if ($this->month == 'all') {
                $dateFrom = Carbon::now()->setYear($this->year)->startOfYear();
                $dateTo = Carbon::now()->setYear($this->year)->endOfYear();
            } else {
                $dateFrom = Carbon::now()->setYear($this->year)->setMonth($this->month + 1)->startOfMonth();
                $dateTo = Carbon::now()->setYear($this->year)->setMonth($this->month + 1)->endOfMonth();
            }
        }

        return [$dateFrom, $dateTo];
    }

    protected function initListsForFields(): void
    {
        // Retrieve all account types
        $accountTypes = AccountType::all();

        // Retrieve all accounts
        $accounts = Account::with(['accountType', 'type', 'parentAccount', 'team'])->get();

        foreach ($accountTypes as $accountType) {
            $typeName = $accountType->name;

            // Check if the group already exists; if not, create it
            if (!isset($groupedAccounts[$typeName])) {
                $groupedAccounts[$typeName] = [];
            }

            // Loop through the accounts and add them to the appropriate group
            foreach ($accounts as $key => $account) {
                if ($accountType->id == $account->account_type_id) {
                    // Use the account ID as the key
                    $groupedAccounts[$typeName][$account->id] = $account->name;
                }
            }
        }

        $this->listsForFields['account'] = $groupedAccounts;
    }

    public function selectedAccount($account_id, $account_name)
    {
        $this->searchAccount = $account_name;
        $this->search = $account_id;
        $this->isOpenDropdown = false;
        $this->resetPage();
        $this->loadPosts();
    }

    public function searching()
    {
        $this->resetPage();
        $this->loadPosts();
    }

    public function updatedSearchAccount()
    {
        // Retrieve all account types
        $accountTypes = AccountType::all();

        // Initialize an empty array to hold the grouped accounts
        $groupedAccounts = [];

        // Retrieve all accounts
        $accountsQuery = Account::with(['accountType', 'type', 'parentAccount', 'team']);

        // Apply search if the search term is provided
        if ($this->searchAccount) {
            $accountsQuery->where('name', 'like', '%' . $this->searchAccount . '%');
        }

        $accounts = $accountsQuery->get();

        // Check if the result set is empty
        if ($accounts->isEmpty()) {
            // Handle the case where no data is found
            $this->listsForFields['account'] = [];
        } else {
            foreach ($accountTypes as $accountType) {
                $typeName = $accountType->name;

                // Check if the group already exists; if not, create it
                if (!isset($groupedAccounts[$typeName])) {
                    $groupedAccounts[$typeName] = [];
                }

                // Loop through the accounts and add them to the appropriate group
                foreach ($accounts as $key => $account) {
                    if ($accountType->id == $account->account_type_id) {
                        // Use the account ID as the key
                        $groupedAccounts[$typeName][$account->id] = $account->name;
                    }
                }

                // Remove account type if it has no associated accounts after searching
                if (empty($groupedAccounts[$typeName])) {
                    unset($groupedAccounts[$typeName]);
                }
            }

            $this->listsForFields['account'] = $groupedAccounts;
        }
        $this->resetPage();
        $this->loadPosts();
    }

    public function updatedSearchDescription()
    {
        $this->resetPage();
        $this->loadPosts();
    }

    public function updatedMonth()
    {
        $this->resetPage();
        $this->loadPosts();
    }

    public function updatedYear()
    {
        $this->resetPage();
        $this->loadPosts();
    }

    public function updatedDateRangeType()
    {
        $this->resetPage();
        $this->loadPosts();
    }

    public function updatedCustomFrom()
    {
        if ($this->customFrom && $this->customTo && $this->customTo < $this->customFrom) {
            $this->customTo = $this->customFrom;
        }
        $this->resetPage();
        $this->loadPosts();
    }

    public function updatedCustomTo()
    {
        if ($this->customFrom && $this->customTo && $this->customTo < $this->customFrom) {
            $this->customTo = $this->customFrom;
        }
        $this->resetPage();
        $this->loadPosts();
    }

    public function downloadCsv()
    {
        [$dateFrom, $dateTo] = $this->getDateRange();

        $query = Account::with(['accountType', 'type', 'parentAccount', 'team', 'journalItems' => function ($subquery) use ($dateFrom, $dateTo) {
            $subquery->with(['journalEntry', 'contact'])->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);

                if ($this->dateRangeType === 'month' && $this->month == 'all') {
                    $innerSubquery->where('is_carry_monthly', 'no');
                }

                if ($this->searchDescription) {
                    $innerSubquery->where('description', 'like', '%' . $this->searchDescription . '%')
                        ->orWhere('reference_number', 'like', '%' . $this->searchDescription . '%')
                        ->orWhereHas('contact', function ($innerSubquery2) {
                            $innerSubquery2->where('company_name', 'LIKE', '%' . $this->searchDescription . '%')
                                ->orWhere('name', 'LIKE', '%' . $this->searchDescription . '%')
                                ->orWhere('email', 'LIKE', '%' . $this->searchDescription . '%');
                        });
                }
            });
        }])->orderBy('type_id');

        if ($this->search) {
            $query = $query->where('id', $this->search);
        }

        $accounts = $query->get();

        $filename = 'General Ledger.csv';

        return Response::streamDownload(function () use ($accounts) {
            $handle = fopen('php://output', 'w');

            // Add UTF-8 BOM for Excel compatibility
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Write CSV headers
            fputcsv($handle, ['Date', 'Ref No.', 'Contact', 'Description', 'Debit (RM)', 'Credit (RM)', 'Balance (RM)']);

            foreach ($accounts as $account) {
                if (
                    $account->journalItems->count() > 0 &&
                    ($account->totalJournalItemsDebit($this->year, $this->month) !== 0 ||
                        $account->totalJournalItemsCredit($this->year, $this->month) !== 0)
                ) {

                    $openBalanceComplete = false;

                    foreach ($account->journalItems as $journalItem) {
                        if (($journalItem->is_openbalance == '1' &&
                                $journalItem->status == 'complete' &&
                                ($journalItem->debit_amount > 0 || $journalItem->credit_amount > 0)) ||
                            $journalItem->is_openbalance == '0'
                        ) {
                            $openBalanceComplete = true;
                            break;
                        }
                    }

                    if ($openBalanceComplete) {
                        // Write account header
                        fputcsv($handle, [$account->name, '', '', '', '', '', '']);

                        $debitTotal = 0.0;
                        $creditTotal = 0.0;
                        $balance = 0.0;

                        $isRetainedEarnings = $account->admin_name === 'Retained Earnings';
                        $retainedEarningsOpeningBalance = null;

                        // Get correct opening balance for Retained Earnings
                        if ($isRetainedEarnings) {
                            $retainedEarningsOpeningBalance = $this->getRetainedEarningsOpening($this->year);
                            $balance = $retainedEarningsOpeningBalance;

                            // For display: if positive, show as credit; if negative, show as debit
                            if ($retainedEarningsOpeningBalance >= 0) {
                                $debitTotal += 0;
                                $creditTotal += abs($retainedEarningsOpeningBalance);
                            } else {
                                $debitTotal += abs($retainedEarningsOpeningBalance);
                                $creditTotal += 0;
                            }

                            // Write correct opening balance entry for Retained Earnings
                            $date = Carbon::create($this->year, $this->startMonthNumber, 1)->format('d-m-Y');
                            $debit = $retainedEarningsOpeningBalance < 0 ? number_format(abs($retainedEarningsOpeningBalance), 2) : '';
                            $credit = $retainedEarningsOpeningBalance >= 0 ? number_format(abs($retainedEarningsOpeningBalance), 2) : '';
                            $balanceFormatted = $balance > 0 ? number_format($balance, 2) : '(' . number_format(abs($balance), 2) . ')';

                            fputcsv($handle, [$date, '', '', 'Balance b/f', $debit, $credit, $balanceFormatted]);
                        }

                        foreach ($account->journalItems as $journalItem) {
                            if (
                                $journalItem->is_openbalance == '1' &&
                                $journalItem->status == 'complete' &&
                                ($journalItem->debit_amount > 0 || $journalItem->credit_amount > 0)
                            ) {
                                // For Retained Earnings, skip opening balance entries as we've already displayed correct one
                                if ($isRetainedEarnings) {
                                    continue;
                                }

                                $balance += $journalItem->debit_amount - $journalItem->credit_amount;
                                $debitTotal += $journalItem->debit_amount;
                                $creditTotal += $journalItem->credit_amount;

                                $date = Carbon::parse($journalItem->journalEntry->date)->format('d-m-Y');
                                $refNo = $journalItem->journalEntry->reference_number ?? '';
                                $contact = $journalItem->contact_id ? $journalItem->contact->company_name : '';
                                $description = $journalItem->description;
                                $debit = $journalItem->debit_amount > 0 ? number_format($journalItem->debit_amount, 2) : '';
                                $credit = $journalItem->credit_amount > 0 ? number_format($journalItem->credit_amount, 2) : '';
                                $balanceFormatted = $balance > 0 ? number_format($balance, 2) : '(' . number_format(abs($balance), 2) . ')';

                                fputcsv($handle, [$date, $refNo, $contact, $description, $debit, $credit, $balanceFormatted]);
                            } elseif ($journalItem->is_openbalance == '0') {
                                // For Retained Earnings, skip any entries with "Balance b/f" description
                                // This catches old duplicate opening balance entries that might not be marked correctly
                                $skipThisRegularEntry = false;
                                if ($isRetainedEarnings) {
                                    $descriptionLower = strtolower(trim($journalItem->description ?? ''));
                                    // Skip entries that contain "balance" and "b/f" (case-insensitive)
                                    // This catches "Balance B/F", "Balance b/f", "Balance B/f", etc.
                                    if (str_contains($descriptionLower, 'balance') && str_contains($descriptionLower, 'b/f')) {
                                        $skipThisRegularEntry = true;
                                    }
                                }

                                if (!$skipThisRegularEntry) {
                                    $balance += $journalItem->debit_amount - $journalItem->credit_amount;
                                    $debitTotal += $journalItem->debit_amount;
                                    $creditTotal += $journalItem->credit_amount;

                                    $date = Carbon::parse($journalItem->journalEntry->date)->format('d-m-Y');
                                    $refNo = $journalItem->journalEntry->reference_number ?? '';
                                    $contact = $journalItem->contact_id ? $journalItem->contact->company_name : '';
                                    $description = $journalItem->description;
                                    $debit = $journalItem->debit_amount > 0 ? number_format($journalItem->debit_amount, 2) : '';
                                    $credit = $journalItem->credit_amount > 0 ? number_format($journalItem->credit_amount, 2) : '';
                                    $balanceFormatted = $balance > 0 ? number_format($balance, 2) : '(' . number_format(abs($balance), 2) . ')';

                                    fputcsv($handle, [$date, $refNo, $contact, $description, $debit, $credit, $balanceFormatted]);
                                }
                            }
                        }

                        // Write total row
                        if ($debitTotal > 0 || $creditTotal > 0) {
                            fputcsv($handle, ['Total', '', '', '', number_format($debitTotal, 2), number_format($creditTotal, 2), '']);
                        }

                        // Empty row separator
                        fputcsv($handle, ['', '', '', '', '', '', '']);
                    }
                }
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function loadPosts()
    {
        $this->readyToLoad = true;
    }

    // Helper method to count rows for an account
    protected function countAccountRows($account)
    {
        if ($account->journalItems->count() == 0) {
            return 0;
        }

        // OPTIMIZATION: For Retained Earnings, skip expensive totalJournalItemsDebit/Credit calls
        // We'll always show it if it has journal items (we handle the opening balance separately)
        $isRetainedEarnings = $account->admin_name === 'Retained Earnings';

        if (!$isRetainedEarnings) {
            // For other accounts, check if they have any debit/credit (expensive but necessary)
            if (
                $account->totalJournalItemsDebit($this->year, $this->month) === 0 &&
                $account->totalJournalItemsCredit($this->year, $this->month) === 0
            ) {
                return 0;
            }
        }

        $openBalanceComplete = false;
        $entryCount = 0;

        foreach ($account->journalItems as $journalItem) {
            if (($journalItem->is_openbalance == '1' &&
                    $journalItem->status == 'complete' &&
                    ($journalItem->debit_amount > 0 || $journalItem->credit_amount > 0)) ||
                $journalItem->is_openbalance == '0'
            ) {
                $openBalanceComplete = true;
                $entryCount++;
            }
        }

        // For Retained Earnings, we always show it if it has items (we add opening balance separately)
        if ($isRetainedEarnings && $account->journalItems->count() > 0) {
            $openBalanceComplete = true;
            // Count entries, but we'll add 1 for the opening balance row in the view
            $entryCount = max($entryCount, 1);
        }

        if (!$openBalanceComplete) {
            return 0;
        }

        // Account header (1) + Journal entries (entryCount) + Total row (1) + Spacer row (1)
        return 1 + $entryCount + 1 + 1;
    }

    // Computed property for accounts (paginator)
    public function getAccountsProperty()
    {
        if (!$this->readyToLoad) {
            return collect();
        }

        // Force Livewire to track page in query string
        // This ensures gotoPage() works correctly

        // Only reset cache if year changed (to allow caching during filtering)
        if ($this->cachedYear !== $this->year) {
            $this->retainedEarningsCache = [];
            $this->cachedYear = $this->year;
        }

        [$dateFrom, $dateTo] = $this->getDateRange();

        // Build journalItems query with eager loading
        $journalItemsQuery = function ($subquery) use ($dateFrom, $dateTo) {
            $subquery->whereHas('journalEntry', function ($innerSubquery) use ($dateFrom, $dateTo) {
                $innerSubquery->whereBetween('date', [$dateFrom, $dateTo]);

                if ($this->dateRangeType === 'month' && $this->month == 'all') {
                    $innerSubquery->where('is_carry_monthly', 'no');
                }

                if ($this->searchDescription) {
                    $innerSubquery->where('description', 'like', '%' . $this->searchDescription . '%')
                        ->orWhere('reference_number', 'like', '%' . $this->searchDescription . '%')
                        ->orWhereHas('contact', function ($innerSubquery2) {
                            $innerSubquery2->where('company_name', 'LIKE', '%' . $this->searchDescription . '%')
                                ->orWhere('name', 'LIKE', '%' . $this->searchDescription . '%')
                                ->orWhere('email', 'LIKE', '%' . $this->searchDescription . '%');
                        });
                }
            });
        };

        $query = Account::with([
            'accountType',
            'type',
            'parentAccount',
            'team',
            'journalItems' => $journalItemsQuery
        ])->orderBy('type_id');

        if ($this->search) {
            $query = $query->where('id', $this->search);
        }

        $allAccounts = $query->get();

        // OPTIMIZATION: Handle Retained Earnings separately to avoid expensive calculations
        $retainedEarningsAccount = $allAccounts->firstWhere('admin_name', 'Retained Earnings');
        $retainedEarningsInResults = false;

        if ($retainedEarningsAccount) {
            // For Retained Earnings, check if it should be displayed without expensive countAccountRows
            // It should be displayed if it has any journal items OR if we're viewing first year
            if ($retainedEarningsAccount->journalItems->count() > 0) {
                $retainedEarningsInResults = true;
                // Calculate opening balance (optimized for first year)
                $correctOpeningBalance = $this->getRetainedEarningsOpening($this->year);
                $retainedEarningsAccount->correctOpeningBalance = $correctOpeningBalance;
            }
        }

        // Filter accounts that have entries (skip Retained Earnings as it's handled above)
        $accountsWithEntries = $allAccounts->filter(function ($account) use ($retainedEarningsAccount) {
            // Skip expensive check for Retained Earnings
            if ($retainedEarningsAccount && $account->id === $retainedEarningsAccount->id) {
                return false; // Will be added separately if needed
            }
            return $this->countAccountRows($account) > 0;
        });

        // Add Retained Earnings back if it should be displayed
        if ($retainedEarningsInResults) {
            $accountsWithEntries->push($retainedEarningsAccount);
        }

        // Sort accounts by type_id to match CSV export order (Retained Earnings position consistency)
        $accountsWithEntries = $accountsWithEntries->sortBy('type_id')->values();

        // Calculate total rows for pagination
        $totalRows = $accountsWithEntries->sum(function ($account) {
            return $this->countAccountRows($account);
        });

        // Paginate by rows (50 rows per page)
        $perPage = 50;
        // Use Livewire's pagination page tracking via public property
        // Livewire's gotoPage() will update $this->page automatically
        $currentPage = max(1, (int) $this->page);
        $startRow = ($currentPage - 1) * $perPage;
        $endRow = $startRow + $perPage;

        // Build accounts for current page
        $rowCount = 0;
        $accountsToShow = collect();
        $firstRowOnPage = null; // Track the first actual row displayed

        foreach ($accountsWithEntries as $account) {
            $accountRows = $this->countAccountRows($account);
            $accountStartRow = $rowCount;
            $accountEndRow = $rowCount + $accountRows;

            // Skip accounts that are completely before the start row
            if ($accountEndRow <= $startRow) {
                $rowCount += $accountRows;
                continue;
            }

            // If we've already passed the end row, stop
            if ($accountStartRow >= $endRow) {
                break;
            }

            // Determine if account should be included on this page
            // Rule: Include if account starts before page OR (starts at/on page AND fits completely)
            // This prevents duplicates and ensures accounts aren't split

            $startsBeforePage = $accountStartRow < $startRow;
            $startsOnOrAfterPage = $accountStartRow >= $startRow;
            $fitsCompletely = $accountEndRow <= $endRow;

            // If account starts on/after page but doesn't fit, skip it (will be on next page)
            if ($startsOnOrAfterPage && !$fitsCompletely) {
                break;
            }

            // Include account if it starts before page (already in progress) 
            // OR starts on/at page and fits completely
            if ($startsBeforePage || ($startsOnOrAfterPage && $fitsCompletely)) {
                $accountsToShow->push($account);

                // Track the first row displayed on this page
                // If this is the first account on this page, set firstRowOnPage
                if ($firstRowOnPage === null) {
                    // If account starts before page, first row on page is startRow + 1
                    // If account starts on/after page, first row is accountStartRow + 1
                    $firstRowOnPage = $startsBeforePage ? ($startRow + 1) : ($accountStartRow + 1);
                }

                $rowCount += $accountRows;

                // Stop if we've passed the end row
                if ($rowCount >= $endRow) {
                    break;
                }
            }
        }

        // Calculate actual row range for current page
        // $rowCount now represents the cumulative rows up to the end of the last account on this page
        $firstRow = $firstRowOnPage ?? ($startRow + 1); // First actual row displayed (1-based index)
        // Last row should be the minimum of actual row count and the end row for this page
        $lastRow = $rowCount > 0 ? min($rowCount, $endRow) : $startRow;

        // Create custom paginator with Livewire-compatible settings
        // Use the current URL without query parameters - Livewire handles query params via gotoPage()
        $baseUrl = strtok(request()->url(), '?');
        $paginator = new class($accountsToShow, $totalRows, $perPage, $currentPage, [
            'path' => $baseUrl,
            'pageName' => 'page',
        ], $firstRow, $lastRow) extends \Illuminate\Pagination\LengthAwarePaginator {
            protected $firstRow;
            protected $lastRow;

            public function __construct($items, $total, $perPage, $currentPage, $options, $firstRow, $lastRow)
            {
                parent::__construct($items, $total, $perPage, $currentPage, $options);
                $this->firstRow = $firstRow;
                $this->lastRow = $lastRow;
            }

            public function firstItem()
            {
                return $this->firstRow;
            }

            public function lastItem()
            {
                return $this->lastRow;
            }
        };

        // Set query parameters for Livewire (preserve all query params except page)
        // Livewire will handle the page parameter automatically via gotoPage()
        $paginator->appends(request()->except('page'));

        return $paginator;
    }

    /**
     * Calculate Net Profit for a specific year
     * Optimized version using bulk queries instead of per-account queries
     */
    private function calculateNetProfitForYear($year, $startMonthNumber, $endMonthNumber, $teamId)
    {
        // Calculate date range for the specific year
        $dateFrom = Carbon::create($year, $startMonthNumber, 1)->startOfDay();
        $dateTo = Carbon::create($year, $endMonthNumber, 1)->addYear()->endOfMonth()->endOfDay();

        if ($startMonthNumber == 1) {
            $dateFrom = Carbon::create($year, 1, 1)->startOfDay();
            $dateTo = Carbon::create($year, 12, 31)->endOfDay();
        }

        // Get account IDs for each type in one query
        $incomeAccountIds = Account::where('account_type_id', 6)->where('team_id', $teamId)->pluck('id')->toArray();
        $otherIncomeAccountIds = Account::where('account_type_id', 7)->where('team_id', $teamId)->pluck('id')->toArray();
        $costOfSalesAccountIds = Account::where('account_type_id', 9)->where('team_id', $teamId)->pluck('id')->toArray();
        $expenseAccountIds = Account::where('account_type_id', 8)->where('team_id', $teamId)->pluck('id')->toArray();
        $taxationAccountIds = Account::where('account_type_id', 10)->where('team_id', $teamId)->pluck('id')->toArray();

        // Calculate Income (account_type_id 6) - bulk query
        $totalIncome = 0;
        if (!empty($incomeAccountIds)) {
            $totalIncome = JournalEntryItem::whereIn('account_id', $incomeAccountIds)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo, $teamId) {
                    $subquery->where('team_id', $teamId)
                        ->whereBetween('date', [$dateFrom, $dateTo])
                        ->where('is_carry_monthly', 'no')
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        })
                        ->where(function ($query) {
                            $query->where('status', '!=', 'draft')
                                ->orWhereNull('status');
                        });
                })
                ->sum('credit_amount');
        }

        // Calculate Other Income (account_type_id 7) - bulk query
        $totalOtherIncome = 0;
        if (!empty($otherIncomeAccountIds)) {
            $totalOtherIncome = JournalEntryItem::whereIn('account_id', $otherIncomeAccountIds)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo, $teamId) {
                    $subquery->where('team_id', $teamId)
                        ->whereBetween('date', [$dateFrom, $dateTo])
                        ->where('is_carry_monthly', 'no')
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        })
                        ->where(function ($query) {
                            $query->where('status', '!=', 'draft')
                                ->orWhereNull('status');
                        });
                })
                ->sum('credit_amount');
        }

        // Calculate Cost of Sales (account_type_id 9) - bulk query
        $totalCostOfSales = 0;
        if (!empty($costOfSalesAccountIds)) {
            $costOfSalesItems = JournalEntryItem::whereIn('account_id', $costOfSalesAccountIds)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo, $teamId) {
                    $subquery->where('team_id', $teamId)
                        ->whereBetween('date', [$dateFrom, $dateTo])
                        ->where('is_carry_monthly', 'no')
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        })
                        ->where(function ($query) {
                            $query->where('status', '!=', 'draft')
                                ->orWhereNull('status');
                        });
                })
                ->selectRaw('SUM(debit_amount - credit_amount) as total')
                ->first();
            $totalCostOfSales = $costOfSalesItems->total ?? 0;
        }

        // Calculate Expenses (account_type_id 8) - bulk query
        $totalExpenses = 0;
        if (!empty($expenseAccountIds)) {
            $expenseItems = JournalEntryItem::whereIn('account_id', $expenseAccountIds)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo, $teamId) {
                    $subquery->where('team_id', $teamId)
                        ->whereBetween('date', [$dateFrom, $dateTo])
                        ->where('is_carry_monthly', 'no')
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status');
                        })
                        ->where(function ($query) {
                            $query->where('status', '!=', 'draft')
                                ->orWhereNull('status');
                        });
                })
                ->selectRaw('SUM(debit_amount - credit_amount) as total')
                ->first();
            $totalExpenses = $expenseItems->total ?? 0;
        }

        // Calculate Taxation (account_type_id 10) - bulk query
        $totalTaxation = 0;
        if (!empty($taxationAccountIds)) {
            $taxationItems = JournalEntryItem::whereIn('account_id', $taxationAccountIds)
                ->whereHas('journalEntry', function ($subquery) use ($dateFrom, $dateTo, $teamId) {
                    $subquery->where('team_id', $teamId)
                        ->whereBetween('date', [$dateFrom, $dateTo])
                        ->where('is_carry_monthly', 'no')
                        ->where(function ($query) {
                            $query->where('status', 'complete')
                                ->orWhereNull('status')
                                ->orWhere('is_carry_forward', 'yes');
                        });
                })
                ->selectRaw('SUM(debit_amount - credit_amount) as total')
                ->first();
            $totalTaxation = $taxationItems->total ?? 0;
        }

        // Net Profit = (Income + Other Income) - Cost of Sales - Expenses - Taxation
        return ($totalIncome + $totalOtherIncome) - $totalCostOfSales - $totalExpenses - $totalTaxation;
    }

    /**
     * Get Retained Earnings closing balance for a specific year
     * Closing RE (Year N) is stored in carry forward entry dated at start of Year N+1
     */
    protected function getRetainedEarningsClosing($year)
    {
        // Check cache to prevent infinite loops
        $cacheKey = 'closing_' . $year;
        if (isset($this->retainedEarningsCache[$cacheKey]) && $this->retainedEarningsCache[$cacheKey] !== null) {
            return $this->retainedEarningsCache[$cacheKey];
        }

        $accountRetainedEarning = Account::where('admin_name', 'Retained Earnings')
            ->where('team_id', auth()->user()->company_id)
            ->first();

        if (!$accountRetainedEarning) {
            $this->retainedEarningsCache[$cacheKey] = 0;
            return 0;
        }

        $company = Company::find(auth()->user()->company_id);
        $startMonth = Carbon::createFromFormat('F', $company->financial_start);
        $startMonthNumber = $startMonth->month;

        $endMonth = Carbon::createFromFormat('F', $company->financial_end);
        $endMonthNumber = $endMonth->month;

        // Closing RE (Year N) is stored in carry forward entry dated at start of Year N+1
        $nextYearCarryForwardDate = Carbon::create($year + 1, $startMonthNumber, 1)->startOfDay();

        // Try to get from carry forward entry
        $carryForwardEntry = JournalEntry::where('is_carry_forward', 'yes')
            ->where('team_id', auth()->user()->company_id)
            ->where('date', $nextYearCarryForwardDate)
            ->first();

        if ($carryForwardEntry) {
            $retainedEarningItem = JournalEntryItem::where('journal_entry_id', $carryForwardEntry->id)
                ->where('account_id', $accountRetainedEarning->id)
                ->where('is_carry_forward', 'yes')
                ->first();

            if ($retainedEarningItem) {
                $result = $retainedEarningItem->credit_amount - $retainedEarningItem->debit_amount;
                $this->retainedEarningsCache[$cacheKey] = $result;
                return $result;
            }
        }

        // Fallback: Calculate manually from opening RE + Net Profit
        // BUT: Avoid this expensive calculation for first year - it should have carry forward entry by now
        // Only calculate if this is NOT the first year (year > first year in system)

        // Quick check: If this looks like first year (no carry forward entries exist), don't calculate
        $hasAnyCarryForward = JournalEntry::where('is_carry_forward', 'yes')
            ->where('team_id', auth()->user()->company_id)
            ->exists();

        if (!$hasAnyCarryForward) {
            // This is first year, should have been handled by opening balance module
            // Return 0 to avoid expensive calculation
            $this->retainedEarningsCache[$cacheKey] = 0;
            return 0;
        }

        // Only calculate if we can get opening RE without recursion
        $openingCacheKey = 'opening_' . $year;
        $openingRE = 0;

        // Check if opening is already calculated or can be calculated safely
        if (isset($this->retainedEarningsCache[$openingCacheKey]) && $this->retainedEarningsCache[$openingCacheKey] !== null) {
            $openingRE = $this->retainedEarningsCache[$openingCacheKey];
        } else {
            // Try to get opening RE, but prevent infinite recursion
            // Mark as calculating
            $this->retainedEarningsCache[$openingCacheKey] = null;
            $openingRE = $this->getRetainedEarningsOpening($year);
        }

        // Only calculate net profit if we have a valid opening RE and it's not null
        // AND if we really need to (carry forward entry should exist for non-first years)
        if ($openingRE !== null) {
            // Cache net profit calculation to avoid recalculating
            $netProfitCacheKey = 'netprofit_' . $year;
            if (!isset($this->retainedEarningsCache[$netProfitCacheKey])) {
                // Only calculate net profit if absolutely necessary (carry forward missing)
                // This should rarely happen for non-first years
                $this->retainedEarningsCache[$netProfitCacheKey] = $this->calculateNetProfitForYear($year, $startMonthNumber, $endMonthNumber, auth()->user()->company_id);
            }
            $netProfit = $this->retainedEarningsCache[$netProfitCacheKey];

            $result = $openingRE + $netProfit;
            $this->retainedEarningsCache[$cacheKey] = $result;
            return $result;
        }

        // If we can't calculate, return 0
        $this->retainedEarningsCache[$cacheKey] = 0;
        return 0;
    }

    /**
     * Get Retained Earnings opening balance for a specific year
     * Opening RE (Year N) = Closing RE (Year N-1)
     * For first year: Get from Opening Balance module
     */
    protected function getRetainedEarningsOpening($year)
    {
        // Check cache to prevent infinite loops and improve performance
        $cacheKey = 'opening_' . $year;
        if (isset($this->retainedEarningsCache[$cacheKey]) && $this->retainedEarningsCache[$cacheKey] !== null) {
            return $this->retainedEarningsCache[$cacheKey];
        }

        // Mark as calculating to prevent recursion
        $this->retainedEarningsCache[$cacheKey] = null;

        $accountRetainedEarning = Account::where('admin_name', 'Retained Earnings')
            ->where('team_id', auth()->user()->company_id)
            ->first();

        if (!$accountRetainedEarning) {
            $this->retainedEarningsCache[$cacheKey] = 0;
            return 0;
        }

        $company = Company::find(auth()->user()->company_id);
        $startMonth = Carbon::createFromFormat('F', $company->financial_start);
        $startMonthNumber = $startMonth->month;

        $previousYear = $year - 1;
        $currentYearCarryForwardDate = Carbon::create($year, $startMonthNumber, 1)->startOfDay();

        // OPTIMIZATION: For first year, try Opening Balance module FIRST (fastest path)
        // Only check carry forward if Opening Balance doesn't exist
        $openingBalanceItem = JournalEntryItem::where('account_id', $accountRetainedEarning->id)
            ->where('is_openbalance', '1')
            ->whereHas('journalEntry', function ($query) {
                $query->where('status', 'complete');
            })
            ->first();

        if ($openingBalanceItem) {
            // Found opening balance - this is likely first year
            // But verify: if carry forward exists for this year, it's not first year
            $hasCarryForwardForThisYear = JournalEntry::where('is_carry_forward', 'yes')
                ->where('team_id', auth()->user()->company_id)
                ->where('date', $currentYearCarryForwardDate)
                ->exists();

            if (!$hasCarryForwardForThisYear || $previousYear <= 0) {
                // No carry forward for this year = first year, use opening balance
                $result = $openingBalanceItem->credit_amount - $openingBalanceItem->debit_amount;
                $this->retainedEarningsCache[$cacheKey] = $result;
                return $result;
            }
        }

        // For non-first year: Opening RE (Year N) = Closing RE (Year N-1)
        // Check if carry forward entry exists for current year (which represents closing of previous year)
        if ($previousYear > 0) {
            $previousYearCarryForward = JournalEntry::where('is_carry_forward', 'yes')
                ->where('team_id', auth()->user()->company_id)
                ->where('date', $currentYearCarryForwardDate)
                ->first();

            if ($previousYearCarryForward) {
                // Non-first year: get from closing of previous year
                $result = $this->getRetainedEarningsClosing($previousYear);
                $this->retainedEarningsCache[$cacheKey] = $result;
                return $result;
            }
        }

        // Fallback: if opening balance exists but no carry forward, use opening balance
        if ($openingBalanceItem) {
            $result = $openingBalanceItem->credit_amount - $openingBalanceItem->debit_amount;
            $this->retainedEarningsCache[$cacheKey] = $result;
            return $result;
        }

        // Last resort: return 0
        $this->retainedEarningsCache[$cacheKey] = 0;
        return 0;
    }

    /**
     * Validate Retained Earnings balance matches between Balance Sheet and General Ledger
     * For QA testing: Balance Sheet RE (closing) year N-1 should equal GL Retained Earnings Balance b/f year N
     */
    public function validateRetainedEarningsBalance($year)
    {
        if ($year <= 0) {
            return ['valid' => false, 'message' => 'Invalid year'];
        }

        // Get Balance Sheet RE closing for year N-1
        $balanceSheetRE = $this->getBalanceSheetRetainedEarningsClosing($year - 1);

        // Get GL Retained Earnings Balance b/f for year N
        $glOpeningRE = $this->getRetainedEarningsOpening($year);

        $difference = abs($balanceSheetRE - $glOpeningRE);

        if ($difference >= 0.01) {
            return [
                'valid' => false,
                'message' => "Mismatch found: Balance Sheet RE (closing) Year " . ($year - 1) . " = " . number_format($balanceSheetRE, 2) .
                    ", GL Retained Earnings Balance b/f Year " . $year . " = " . number_format($glOpeningRE, 2) .
                    ", Difference = " . number_format($difference, 2),
                'balance_sheet_re' => $balanceSheetRE,
                'gl_opening_re' => $glOpeningRE,
                'difference' => $difference
            ];
        }

        return [
            'valid' => true,
            'message' => "Match: Both values are " . number_format($glOpeningRE, 2),
            'balance_sheet_re' => $balanceSheetRE,
            'gl_opening_re' => $glOpeningRE,
            'difference' => $difference
        ];
    }

    /**
     * Get Balance Sheet Retained Earnings closing for a specific year
     * This replicates the logic from BalanceSheet::calculateAmountRetained()
     * but returns the closing value for the specified year
     */
    private function getBalanceSheetRetainedEarningsClosing($year)
    {
        $accountRetainedEarning = Account::where('admin_name', 'Retained Earnings')
            ->where('team_id', auth()->user()->company_id)
            ->first();

        if (!$accountRetainedEarning) {
            return 0;
        }

        $company = Company::find(auth()->user()->company_id);
        $startMonth = Carbon::createFromFormat('F', $company->financial_start);
        $startMonthNumber = $startMonth->month;

        $endMonth = Carbon::createFromFormat('F', $company->financial_end);
        $endMonthNumber = $endMonth->month;

        // The Retained Earning closing for Year N is stored in carry forward entry dated at start of Year N+1
        $nextYearCarryForwardDate = Carbon::create($year + 1, $startMonthNumber, 1)->startOfDay();

        // Try to get from carry forward entry
        $carryForwardEntry = JournalEntry::where('is_carry_forward', 'yes')
            ->where('team_id', auth()->user()->company_id)
            ->where('date', $nextYearCarryForwardDate)
            ->first();

        if ($carryForwardEntry) {
            $retainedEarningItem = JournalEntryItem::where('journal_entry_id', $carryForwardEntry->id)
                ->where('account_id', $accountRetainedEarning->id)
                ->where('is_carry_forward', 'yes')
                ->first();

            if ($retainedEarningItem) {
                $retained_total = $retainedEarningItem->credit_amount - $retainedEarningItem->debit_amount;

                // Verify by calculating: RE(prev) + Net Profit
                $previousYear = $year - 1;
                if ($previousYear > 0) {
                    $prevPrevYear = $previousYear - 1;
                    $prevPrevCarryForwardDate = Carbon::create($previousYear, $startMonthNumber, 1)->startOfDay();

                    $prevPrevCarryForward = JournalEntry::where('is_carry_forward', 'yes')
                        ->where('team_id', auth()->user()->company_id)
                        ->where('date', $prevPrevCarryForwardDate)
                        ->first();

                    $prevPrevRE = 0;
                    if ($prevPrevCarryForward) {
                        $prevPrevREItem = JournalEntryItem::where('journal_entry_id', $prevPrevCarryForward->id)
                            ->where('account_id', $accountRetainedEarning->id)
                            ->where('is_carry_forward', 'yes')
                            ->first();
                        if ($prevPrevREItem) {
                            $prevPrevRE = $prevPrevREItem->credit_amount - $prevPrevREItem->debit_amount;
                        }
                    }

                    $prevYearNetProfit = $this->calculateNetProfitForYear($previousYear, $startMonthNumber, $endMonthNumber, auth()->user()->company_id);
                    $expectedRE = $prevPrevRE + $prevYearNetProfit;

                    // If significantly different, use calculated value
                    if (abs($retained_total - $expectedRE) > 0.01) {
                        $retained_total = $expectedRE;
                    }
                }

                return $retained_total;
            }
        }

        // Fallback: Calculate from previous year's RE + Net Profit
        $previousYear = $year - 1;
        if ($previousYear > 0) {
            $prevPrevYear = $previousYear - 1;
            $prevPrevCarryForwardDate = Carbon::create($previousYear, $startMonthNumber, 1)->startOfDay();

            $prevPrevCarryForward = JournalEntry::where('is_carry_forward', 'yes')
                ->where('team_id', auth()->user()->company_id)
                ->where('date', $prevPrevCarryForwardDate)
                ->first();

            $prevPrevRE = 0;
            if ($prevPrevCarryForward) {
                $prevPrevREItem = JournalEntryItem::where('journal_entry_id', $prevPrevCarryForward->id)
                    ->where('account_id', $accountRetainedEarning->id)
                    ->where('is_carry_forward', 'yes')
                    ->first();
                if ($prevPrevREItem) {
                    $prevPrevRE = $prevPrevREItem->credit_amount - $prevPrevREItem->debit_amount;
                }
            }

            $prevYearNetProfit = $this->calculateNetProfitForYear($previousYear, $startMonthNumber, $endMonthNumber, auth()->user()->company_id);
            return $prevPrevRE + $prevYearNetProfit;
        }

        return 0;
    }

    public function render()
    {
        return view('livewire.userview.reporting.general-ledger');
    }
}
