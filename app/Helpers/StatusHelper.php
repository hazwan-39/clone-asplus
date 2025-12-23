<?php

namespace App\Helpers;
use Carbon\Carbon;

//can add the class in config.app alias
class StatusHelper
{
    public static function statusInvoiceShow($status)
    {

        if ($status == 'draft') {
            return " <span class='text-sm text-blueGray-500 font-medium'>Your invoice still in draft</span>";
        }

        if ($status == 'new') {
            return " <span class='text-sm text-blueGray-500 font-medium'>Your invoice is awaiting payment</span>";
        }

        if ($status == 'overdue') {
            return " <span class='text-sm text-red-500 font-medium'>Overdue</span>";
        }

        if ($status == 'partially') {
            return " <span class='text-sm text-blueGray-500 font-medium'>Your invoice is partially paid</span>";
        }

        if ($status == 'paid') {
            return " <span class='text-sm text-blueGray-500 font-medium'>Your invoice is paid in full</span>";
        }

        if ($status == 'coming_due') {
            return " <span class='text-sm text-red-500 font-medium'>Coming due</span>";
        }
    }

    public static function statusPurchaseBillShow($status)
    {

        if ($status == 'draft') {
            return " <span class='text-sm text-blueGray-500 font-medium'>Your bills still in draft</span>";
        }

        if ($status == 'new') {
            return " <span class='text-sm text-blueGray-500 font-medium'>Your bills is awaiting payment</span>";
        }

        if ($status == 'overdue') {
            return " <span class='text-sm text-red-500 font-medium'>Overdue</span>";
        }

        if ($status == 'partially') {
            return " <span class='text-sm text-blueGray-500 font-medium'>Your bills is partially paid</span>";
        }

        if ($status == 'paid') {
            return " <span class='text-sm text-blueGray-500 font-medium'>Your bills is paid in full</span>";
        }

        if ($status == 'coming_due') {
            return " <span class='text-sm text-red-500 font-medium'>Coming due</span>";
        }
    }

    public static function statusInvoice($status)
    {
        if ($status == 'draft') {
            return " <span
                class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium ring-1 ring-inset
                text-gray-600 bg-gray-50 border'>Draft</span>";
        }

        if ($status == 'new') {
            return " <span
                class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium
                text-white bg-blueGray-800 border'>New</span>";
        }

        if ($status == 'overdue') {
            return " <span class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium
                bg-red-500 text-white'>Overdue</span>";
        }

        if ($status == 'partially') {
            return "  <span
            class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium
            text-white bg-orange-500 border'>Partially Paid
            </span>";
        }

        if ($status == 'paid') {
            return " <span
                class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium bg-green-500 text-white'>Paid
            </span>";
        }

        if ($status == 'coming_due') {
            return " <span
                class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium bg-red-500 text-white'>Coming Due
            </span>";
        }
    }

    public static function statusQuotation($status)
    {

        if ($status == 'pending') {
            return " <span
                class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium ring-1 ring-inset
                text-gray-600 bg-gray-50 border'>Pending</span>";
        }

        if ($status == 'new') {
            return " <span
                class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium
                text-white bg-blueGray-800 border'>New</span>";
        }
        if ($status == 'draft') {
            return " <span
                class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium ring-1 ring-inset
                text-gray-600 bg-gray-50 border'>Draft</span>";
        }
        if ($status == 'declined') {
            return " <span class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium
                bg-red-500 text-white'>Declined</span>";
        }
        if ($status == 'overdue') {
            return " <span class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium
                bg-red-500 text-white'>Overdue</span>";
        }
        if ($status == 'coming_due') {
            return " <span class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium
                bg-red-500 text-white'>Coming Due</span>";
        }
        if ($status == 'accepted') {
            return " <span
                class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium bg-green-100'>Accepted
            </span>";
        }
    }

    public static function statusSubscription($status)
    {

        if ($status == 'active') {
            return " <span
                class='text-sm text-green-600 font-medium'>Active
            </span>";
        }
        if ($status == 'inactive') {
            return " <span class='text-sm text-red-500 font-medium'>Inactive</span>";
        }
        if ($status == 'pending') {
            return " <span
                class='text-sm text-gray-500 font-medium'>Pending</span>";
        }

        if ($status == 'trial') {
            return " <span
                class='text-sm text-gray-500 font-medium'>Trial Package</span>";
        }
    }

    public static function statusSubscriptionPayment($status)
    {

        if ($status == 'approved') {
            return " <span
                class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium bg-green-100'>Approved
            </span>";
        }
        if ($status == 'failed') {
            return " <span class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium
                bg-red-500 text-white'>Failed</span>";
        }
        if ($status == 'pending') {
            return " <span
                class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium ring-1 ring-inset
                text-gray-600 bg-gray-50 border'>Pending</span>";
        }
        if ($status == 'trial') {
            return " <span
                class='rounded-md whitespace-nowrap mt-0.5 px-2 py-1 text-xs font-medium ring-1 ring-inset
                text-gray-600 bg-gray-50 border'>Trial Package</span>";
        }
    }
}
