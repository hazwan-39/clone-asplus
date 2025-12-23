<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            [
                'id'    => 1,
                'title' => 'auth_profile_edit',
            ],
            [
                'id'    => 2,
                'title' => 'user_management_access',
            ],
            [
                'id'    => 3,
                'title' => 'permission_create',
            ],
            [
                'id'    => 4,
                'title' => 'permission_edit',
            ],
            [
                'id'    => 5,
                'title' => 'permission_show',
            ],
            [
                'id'    => 6,
                'title' => 'permission_delete',
            ],
            [
                'id'    => 7,
                'title' => 'permission_access',
            ],
            [
                'id'    => 8,
                'title' => 'role_create',
            ],
            [
                'id'    => 9,
                'title' => 'role_edit',
            ],
            [
                'id'    => 10,
                'title' => 'role_show',
            ],
            [
                'id'    => 11,
                'title' => 'role_delete',
            ],
            [
                'id'    => 12,
                'title' => 'role_access',
            ],
            [
                'id'    => 13,
                'title' => 'user_create',
            ],
            [
                'id'    => 14,
                'title' => 'user_edit',
            ],
            [
                'id'    => 15,
                'title' => 'user_show',
            ],
            [
                'id'    => 16,
                'title' => 'user_delete',
            ],
            [
                'id'    => 17,
                'title' => 'user_access',
            ],
            [
                'id'    => 18,
                'title' => 'team_create',
            ],
            [
                'id'    => 19,
                'title' => 'team_edit',
            ],
            [
                'id'    => 20,
                'title' => 'team_show',
            ],
            [
                'id'    => 21,
                'title' => 'team_delete',
            ],
            [
                'id'    => 22,
                'title' => 'team_access',
            ],
            [
                'id'    => 23,
                'title' => 'audit_log_show',
            ],
            [
                'id'    => 24,
                'title' => 'audit_log_access',
            ],
            [
                'id'    => 25,
                'title' => 'user_alert_create',
            ],
            [
                'id'    => 26,
                'title' => 'user_alert_edit',
            ],
            [
                'id'    => 27,
                'title' => 'user_alert_show',
            ],
            [
                'id'    => 28,
                'title' => 'user_alert_delete',
            ],
            [
                'id'    => 29,
                'title' => 'user_alert_access',
            ],
            [
                'id'    => 30,
                'title' => 'company_create',
            ],
            [
                'id'    => 31,
                'title' => 'company_edit',
            ],
            [
                'id'    => 32,
                'title' => 'company_show',
            ],
            [
                'id'    => 33,
                'title' => 'company_delete',
            ],
            [
                'id'    => 34,
                'title' => 'company_access',
            ],
            [
                'id'    => 35,
                'title' => 'setting_access',
            ],
            [
                'id'    => 36,
                'title' => 'contact_create',
            ],
            [
                'id'    => 37,
                'title' => 'contact_edit',
            ],
            [
                'id'    => 38,
                'title' => 'contact_show',
            ],
            [
                'id'    => 39,
                'title' => 'contact_delete',
            ],
            [
                'id'    => 40,
                'title' => 'contact_access',
            ],
            [
                'id'    => 41,
                'title' => 'chart_of_account_access',
            ],
            [
                'id'    => 42,
                'title' => 'account_type_create',
            ],
            [
                'id'    => 43,
                'title' => 'account_type_edit',
            ],
            [
                'id'    => 44,
                'title' => 'account_type_show',
            ],
            [
                'id'    => 45,
                'title' => 'account_type_delete',
            ],
            [
                'id'    => 46,
                'title' => 'account_type_access',
            ],
            [
                'id'    => 47,
                'title' => 'account_category_create',
            ],
            [
                'id'    => 48,
                'title' => 'account_category_edit',
            ],
            [
                'id'    => 49,
                'title' => 'account_category_show',
            ],
            [
                'id'    => 50,
                'title' => 'account_category_delete',
            ],
            [
                'id'    => 51,
                'title' => 'account_category_access',
            ],
            [
                'id'    => 52,
                'title' => 'account_create',
            ],
            [
                'id'    => 53,
                'title' => 'account_edit',
            ],
            [
                'id'    => 54,
                'title' => 'account_show',
            ],
            [
                'id'    => 55,
                'title' => 'account_delete',
            ],
            [
                'id'    => 56,
                'title' => 'account_access',
            ],
            [
                'id'    => 57,
                'title' => 'company_user_create',
            ],
            [
                'id'    => 58,
                'title' => 'company_user_edit',
            ],
            [
                'id'    => 59,
                'title' => 'company_user_show',
            ],
            [
                'id'    => 60,
                'title' => 'company_user_delete',
            ],
            [
                'id'    => 61,
                'title' => 'company_user_access',
            ],
            [
                'id'    => 62,
                'title' => 'journal_entry_create',
            ],
            [
                'id'    => 63,
                'title' => 'journal_entry_edit',
            ],
            [
                'id'    => 64,
                'title' => 'journal_entry_show',
            ],
            [
                'id'    => 65,
                'title' => 'journal_entry_delete',
            ],
            [
                'id'    => 66,
                'title' => 'journal_entry_access',
            ],
            [
                'id'    => 67,
                'title' => 'accounting_access',
            ],
            [
                'id'    => 68,
                'title' => 'journal_entry_item_create',
            ],
            [
                'id'    => 69,
                'title' => 'journal_entry_item_edit',
            ],
            [
                'id'    => 70,
                'title' => 'journal_entry_item_show',
            ],
            [
                'id'    => 71,
                'title' => 'journal_entry_item_delete',
            ],
            [
                'id'    => 72,
                'title' => 'journal_entry_item_access',
            ],
            [
                'id'    => 73,
                'title' => 'transaction_create',
            ],
            [
                'id'    => 74,
                'title' => 'transaction_edit',
            ],
            [
                'id'    => 75,
                'title' => 'transaction_show',
            ],
            [
                'id'    => 76,
                'title' => 'transaction_delete',
            ],
            [
                'id'    => 77,
                'title' => 'transaction_access',
            ],
            [
                'id'    => 78,
                'title' => 'tax_create',
            ],
            [
                'id'    => 79,
                'title' => 'tax_edit',
            ],
            [
                'id'    => 80,
                'title' => 'tax_show',
            ],
            [
                'id'    => 81,
                'title' => 'tax_delete',
            ],
            [
                'id'    => 82,
                'title' => 'tax_access',
            ],
            [
                'id'    => 83,
                'title' => 'item_create',
            ],
            [
                'id'    => 84,
                'title' => 'item_edit',
            ],
            [
                'id'    => 85,
                'title' => 'item_show',
            ],
            [
                'id'    => 86,
                'title' => 'item_delete',
            ],
            [
                'id'    => 87,
                'title' => 'item_access',
            ],
            [
                'id'    => 88,
                'title' => 'sale_access',
            ],
            [
                'id'    => 89,
                'title' => 'payment_term_create',
            ],
            [
                'id'    => 90,
                'title' => 'payment_term_edit',
            ],
            [
                'id'    => 91,
                'title' => 'payment_term_show',
            ],
            [
                'id'    => 92,
                'title' => 'payment_term_delete',
            ],
            [
                'id'    => 93,
                'title' => 'payment_term_access',
            ],
            [
                'id'    => 94,
                'title' => 'invoice_create',
            ],
            [
                'id'    => 95,
                'title' => 'invoice_edit',
            ],
            [
                'id'    => 96,
                'title' => 'invoice_show',
            ],
            [
                'id'    => 97,
                'title' => 'invoice_delete',
            ],
            [
                'id'    => 98,
                'title' => 'invoice_access',
            ],
            [
                'id'    => 99,
                'title' => 'invoice_item_create',
            ],
            [
                'id'    => 100,
                'title' => 'invoice_item_edit',
            ],
            [
                'id'    => 101,
                'title' => 'invoice_item_show',
            ],
            [
                'id'    => 102,
                'title' => 'invoice_item_delete',
            ],
            [
                'id'    => 103,
                'title' => 'invoice_item_access',
            ],
            [
                'id'    => 104,
                'title' => 'payment_create',
            ],
            [
                'id'    => 105,
                'title' => 'payment_edit',
            ],
            [
                'id'    => 106,
                'title' => 'payment_show',
            ],
            [
                'id'    => 107,
                'title' => 'payment_delete',
            ],
            [
                'id'    => 108,
                'title' => 'payment_access',
            ],
            [
                'id'    => 109,
                'title' => 'quotation_create',
            ],
            [
                'id'    => 110,
                'title' => 'quotation_edit',
            ],
            [
                'id'    => 111,
                'title' => 'quotation_show',
            ],
            [
                'id'    => 112,
                'title' => 'quotation_delete',
            ],
            [
                'id'    => 113,
                'title' => 'quotation_access',
            ],
            [
                'id'    => 114,
                'title' => 'quotation_item_create',
            ],
            [
                'id'    => 115,
                'title' => 'quotation_item_edit',
            ],
            [
                'id'    => 116,
                'title' => 'quotation_item_show',
            ],
            [
                'id'    => 117,
                'title' => 'quotation_item_delete',
            ],
            [
                'id'    => 118,
                'title' => 'quotation_item_access',
            ],
            [
                'id'    => 119,
                'title' => 'bank_account_create',
            ],
            [
                'id'    => 120,
                'title' => 'bank_account_edit',
            ],
            [
                'id'    => 121,
                'title' => 'bank_account_show',
            ],
            [
                'id'    => 122,
                'title' => 'bank_account_delete',
            ],
            [
                'id'    => 123,
                'title' => 'bank_account_access',
            ],
            [
                'id'    => 124,
                'title' => 'bank_access',
            ],
            [
                'id'    => 125,
                'title' => 'bank_transaction_create',
            ],
            [
                'id'    => 126,
                'title' => 'bank_transaction_edit',
            ],
            [
                'id'    => 127,
                'title' => 'bank_transaction_show',
            ],
            [
                'id'    => 128,
                'title' => 'bank_transaction_delete',
            ],
            [
                'id'    => 129,
                'title' => 'bank_transaction_access',
            ],
            [
                'id'    => 130,
                'title' => 'account_transfer_create',
            ],
            [
                'id'    => 131,
                'title' => 'account_transfer_edit',
            ],
            [
                'id'    => 132,
                'title' => 'account_transfer_show',
            ],
            [
                'id'    => 133,
                'title' => 'account_transfer_delete',
            ],
            [
                'id'    => 134,
                'title' => 'account_transfer_access',
            ],
            [
                'id'    => 135,
                'title' => 'package_create',
            ],
            [
                'id'    => 136,
                'title' => 'package_edit',
            ],
            [
                'id'    => 137,
                'title' => 'package_show',
            ],
            [
                'id'    => 138,
                'title' => 'package_delete',
            ],
            [
                'id'    => 139,
                'title' => 'package_access',
            ],
            [
                'id'    => 140,
                'title' => 'subscription_create',
            ],
            [
                'id'    => 141,
                'title' => 'subscription_edit',
            ],
            [
                'id'    => 142,
                'title' => 'subscription_show',
            ],
            [
                'id'    => 143,
                'title' => 'subscription_delete',
            ],
            [
                'id'    => 144,
                'title' => 'subscription_access',
            ],
            [
                'id'    => 145,
                'title' => 'subscription_plan_access',
            ],
            [
                'id'    => 146,
                'title' => 'purchase_access',
            ],
            [
                'id'    => 147,
                'title' => 'purchase_order_create',
            ],
            [
                'id'    => 148,
                'title' => 'purchase_order_edit',
            ],
            [
                'id'    => 149,
                'title' => 'purchase_order_show',
            ],
            [
                'id'    => 150,
                'title' => 'purchase_order_delete',
            ],
            [
                'id'    => 151,
                'title' => 'purchase_order_access',
            ],
            [
                'id'    => 152,
                'title' => 'purchase_order_item_create',
            ],
            [
                'id'    => 153,
                'title' => 'purchase_order_item_edit',
            ],
            [
                'id'    => 154,
                'title' => 'purchase_order_item_show',
            ],
            [
                'id'    => 155,
                'title' => 'purchase_order_item_delete',
            ],
            [
                'id'    => 156,
                'title' => 'purchase_order_item_access',
            ],
            [
                'id'    => 157,
                'title' => 'purchase_payment_create',
            ],
            [
                'id'    => 158,
                'title' => 'purchase_payment_edit',
            ],
            [
                'id'    => 159,
                'title' => 'purchase_payment_show',
            ],
            [
                'id'    => 160,
                'title' => 'purchase_payment_delete',
            ],
            [
                'id'    => 161,
                'title' => 'purchase_payment_access',
            ],
            [
                'id'    => 162,
                'title' => 'system_type_create',
            ],
            [
                'id'    => 163,
                'title' => 'system_type_edit',
            ],
            [
                'id'    => 164,
                'title' => 'system_type_show',
            ],
            [
                'id'    => 165,
                'title' => 'system_type_delete',
            ],
            [
                'id'    => 166,
                'title' => 'system_type_access',
            ],
            [
                'id'    => 167,
                'title' => 'asset_type_create',
            ],
            [
                'id'    => 168,
                'title' => 'asset_type_edit',
            ],
            [
                'id'    => 169,
                'title' => 'asset_type_show',
            ],
            [
                'id'    => 170,
                'title' => 'asset_type_delete',
            ],
            [
                'id'    => 171,
                'title' => 'asset_type_access',
            ],
            [
                'id'    => 172,
                'title' => 'asset_create',
            ],
            [
                'id'    => 173,
                'title' => 'asset_edit',
            ],
            [
                'id'    => 174,
                'title' => 'asset_show',
            ],
            [
                'id'    => 175,
                'title' => 'asset_delete',
            ],
            [
                'id'    => 176,
                'title' => 'asset_access',
            ],
            [
                'id'    => 177,
                'title' => 'fixed_asset_access',
            ],
            [
                'id'    => 178,
                'title' => 'asset_depreciation_create',
            ],
            [
                'id'    => 179,
                'title' => 'asset_depreciation_edit',
            ],
            [
                'id'    => 180,
                'title' => 'asset_depreciation_show',
            ],
            [
                'id'    => 181,
                'title' => 'asset_depreciation_delete',
            ],
            [
                'id'    => 182,
                'title' => 'asset_depreciation_access',
            ],
            [
                'id'    => 183,
                'title' => 'receipt_create',
            ],
            [
                'id'    => 184,
                'title' => 'receipt_edit',
            ],
            [
                'id'    => 185,
                'title' => 'receipt_show',
            ],
            [
                'id'    => 186,
                'title' => 'receipt_delete',
            ],
            [
                'id'    => 187,
                'title' => 'receipt_access',
            ],
            [
                'id'    => 188,
                'title' => 'receipt_item_create',
            ],
            [
                'id'    => 189,
                'title' => 'receipt_item_edit',
            ],
            [
                'id'    => 190,
                'title' => 'receipt_item_show',
            ],
            [
                'id'    => 191,
                'title' => 'receipt_item_delete',
            ],
            [
                'id'    => 192,
                'title' => 'receipt_item_access',
            ],
        ];

        Permission::insert($permissions);
    }
}
