<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'Seller', 'prefix' => 'seller', 'as' => 'seller.'], function () {

    /*authentication*/
    Route::group(['namespace' => 'Auth', 'prefix' => 'auth', 'as' => 'auth.'], function () {
        Route::get('/code/captcha/{tmp}', 'LoginController@captcha')->name('default-captcha');
        Route::get('login', 'LoginController@login')->name('login')->middleware('seller_cross_guest');
        Route::post('login', 'LoginController@submit');
        Route::get('logout', 'LoginController@logout')->name('logout');

        Route::get('forgot-password', 'ForgotPasswordController@forgot_password')->name('forgot-password');
        Route::post('forgot-password', 'ForgotPasswordController@reset_password_request');
        Route::get('otp-verification', 'ForgotPasswordController@otp_verification')->name('otp-verification');
        Route::post('otp-verification', 'ForgotPasswordController@otp_verification_submit');
        Route::get('reset-password', 'ForgotPasswordController@reset_password_index')->name('reset-password');
        Route::post('reset-password', 'ForgotPasswordController@reset_password_submit');
    });

    /*seller employee authentication*/
    Route::group(['namespace' => 'Auth', 'prefix' => 'auth', 'as' => 'auth.'], function () {
        Route::get('/code/captcha/{tmp}', 'SellerEmployeeLoginController@captcha')->name('employee.default-captcha');
        Route::get('employee/login', 'SellerEmployeeLoginController@login')->name('employee.login')->middleware('seller_cross_guest');
        Route::post('employee/login', 'SellerEmployeeLoginController@submit')->name('employee.submit');
        Route::get('employee/logout', 'SellerEmployeeLoginController@logout')->name('employee.logout');
    });

    /*authenticated*/
    Route::group(['middleware' => ['seller']], function () {
        //dashboard routes

        Route::get('/get-order-data', 'SystemController@order_data')->name('get-order-data');

        Route::group(['prefix' => 'dashboard', 'as' => 'dashboard.'], function () {
            Route::get('dashboard', 'DashboardController@dashboard');
            Route::get('/', 'DashboardController@dashboard')->name('index');
            Route::post('order-stats', 'DashboardController@order_stats')->name('order-stats');
            Route::post('business-overview', 'DashboardController@business_overview')->name('business-overview');
            Route::get('earning-statistics', 'DashboardController@get_earning_statitics')->name('earning-statistics');
        });

        Route::group(['prefix' => 'product', 'as' => 'product.'], function () {
            Route::post('image-upload', 'ProductController@imageUpload')->name('image-upload');
            Route::get('remove-image', 'ProductController@remove_image')->name('remove-image');
            Route::get('add-new', 'ProductController@add_new')->name('add-new')->middleware('seller_module:product_management');
            Route::post('add-new', 'ProductController@store')->middleware('seller_module:product_management');
            Route::post('status-update', 'ProductController@status_update')->name('status-update')->middleware('seller_module:product_management');
            Route::get('list', 'ProductController@list')->name('list')->middleware('seller_module:product_management');
            Route::post('bulk-update', 'ProductController@bulkUpdate')->name('bulk-update')->middleware('seller_module:product_management');
            Route::get('stock-limit-list/{type}', 'ProductController@stock_limit_list')->name('stock-limit-list')->middleware('seller_module:product_management');
            Route::get('get-variations', 'ProductController@get_variations')->name('get-variations')->middleware('seller_module:product_management');
            Route::post('update-quantity', 'ProductController@update_quantity')->name('update-quantity')->middleware('seller_module:product_management');
            Route::get('edit/{id}', 'ProductController@edit')->name('edit')->middleware('seller_module:product_management');
            Route::post('update/{id}', 'ProductController@update')->name('update')->middleware('seller_module:product_management');
            Route::post('sku-combination', 'ProductController@sku_combination')->name('sku-combination')->middleware('seller_module:product_management');
            Route::get('get-categories', 'ProductController@get_categories')->name('get-categories')->middleware('seller_module:product_management');
            Route::get('barcode', 'ProductController@get_categories')->name('get-categories')->middleware('seller_module:product_management');
            Route::get('barcode/{id}', 'ProductController@barcode')->name('barcode')->middleware('seller_module:product_management');

            Route::delete('delete/{id}', 'ProductController@delete')->name('delete')->middleware('seller_module:product_management');

            Route::get('view/{id}', 'ProductController@view')->name('view')->middleware('seller_module:product_management');
            Route::get('bulk-import', 'ProductController@bulk_import_index')->name('bulk-import')->middleware('seller_module:product_management');
            Route::post('bulk-import', 'ProductController@bulk_import_data')->middleware('seller_module:product_management');
            Route::get('bulk-export', 'ProductController@bulk_export_data')->name('bulk-export')->middleware('seller_module:product_management');
        });

        Route::group(['prefix' => 'report', 'as' => 'report.'], function () {
            Route::get('all-product', 'ProductReportController@all_product')->name('all-product')->middleware('seller_module:reports_analysis');
            Route::get('all-product-excel', 'ProductReportController@all_product_export_excel')->name('all-product-excel')->middleware('seller_module:reports_analysis');

            Route::get('stock-product-report', 'ProductReportController@stock_product_report')->name('stock-product-report')->middleware('seller_module:reports_analysis');
            Route::get('product-stock-export', 'ProductReportController@product_stock_export')->name('product-stock-export')->middleware('seller_module:reports_analysis');

            Route::get('order-report', 'OrderReportController@order_report')->name('order-report')->middleware('seller_module:reports_analysis');
            Route::get('order-report-excel', 'OrderReportController@order_report_export_excel')->name('order-report-excel')->middleware('seller_module:reports_analysis');
            Route::any('set-date', 'ReportController@set_date')->name('set-date')->middleware('seller_module:reports_analysis');
        });

        Route::group(['prefix' => 'coupon', 'as' => 'coupon.'], function () {
            Route::get('add-new', 'CouponController@add_new')->name('add-new')->middleware('actch')->middleware('seller_module:promotion_management');
            Route::post('store-coupon', 'CouponController@store')->name('store-coupon')->middleware('seller_module:promotion_management');
            Route::get('update/{id}', 'CouponController@edit')->name('update')->middleware('actch')->middleware('seller_module:promotion_management');
            Route::post('update/{id}', 'CouponController@update')->middleware('seller_module:promotion_management');
            Route::get('quick-view-details', 'CouponController@quick_view_details')->name('quick-view-details')->middleware('seller_module:promotion_management');
            Route::get('status/{id}/{status}', 'CouponController@status_update')->name('status')->middleware('seller_module:promotion_management');
            Route::delete('delete/{id}', 'CouponController@delete')->name('delete')->middleware('seller_module:promotion_management');

        });
        Route::group(['prefix' => 'transaction', 'as' => 'transaction.'], function () {
            Route::get('order-list', 'TransactionReportController@order_transaction_list')->name('order-list')->middleware('seller_module:reports_analysis');
            Route::get('pdf-order-wise-transaction', 'TransactionReportController@pdf_order_wise_transaction')->name('pdf-order-wise-transaction')->middleware('seller_module:reports_analysis');
            Route::get('order-transaction-export-excel', 'TransactionReportController@order_transaction_export_excel')->name('order-transaction-export-excel')->middleware('seller_module:reports_analysis');
            Route::get('order-transaction-summary-pdf', 'TransactionReportController@order_transaction_summary_pdf')->name('order-transaction-summary-pdf')->middleware('seller_module:reports_analysis');
            Route::get('expense-list', 'TransactionReportController@expense_transaction_list')->name('expense-list')->middleware('seller_module:reports_analysis');
            Route::get('pdf-order-wise-expense-transaction', 'TransactionReportController@pdf_order_wise_expense_transaction')->name('pdf-order-wise-expense-transaction')->middleware('seller_module:reports_analysis');
            Route::get('expense-transaction-summary-pdf', 'TransactionReportController@expense_transaction_summary_pdf')->name('expense-transaction-summary-pdf')->middleware('seller_module:reports_analysis');
            Route::get('expense-transaction-export-excel', 'TransactionReportController@expense_transaction_export_excel')->name('expense-transaction-export-excel')->middleware('seller_module:reports_analysis');
        });
        //refund request
        Route::group(['prefix' => 'refund', 'as' => 'refund.'], function () {
            Route::get('list/{status}', 'RefundController@list')->name('list')->middleware('seller_module:order_management');
            Route::get('details/{id}', 'RefundController@details')->name('details')->middleware('seller_module:order_management');
            Route::get('inhouse-order-filter', 'RefundController@inhouse_order_filter')->name('inhouse-order-filter')->middleware('seller_module:order_management');
            Route::post('refund-status-update', 'RefundController@refund_status_update')->name('refund-status-update')->middleware('seller_module:order_management');

        });
        Route::group(['prefix' => 'orders', 'as' => 'orders.'], function () {
            Route::get('list/{status}', 'OrderController@list')->name('list')->middleware('seller_module:order_management');
            Route::get('customers', 'OrderController@get_customers')->name('customers')->middleware('seller_module:order_management');
            Route::get('details/{id}', 'OrderController@details')->name('details')->middleware('seller_module:order_management');
            Route::get('generate-invoice/{id}', 'OrderController@generate_invoice')->name('generate-invoice')->middleware('seller_module:order_management');
            Route::post('status', 'OrderController@status')->name('status')->middleware('seller_module:order_management');
            Route::post('amount-date-update', 'OrderController@amount_date_update')->name('amount-date-update')->middleware('seller_module:order_management');
            Route::post('productStatus', 'OrderController@productStatus')->name('productStatus')->middleware('seller_module:order_management');
            Route::post('payment-status', 'OrderController@payment_status')->name('payment-status')->middleware('seller_module:order_management');
            Route::post('digital-file-upload-after-sell', 'OrderController@digital_file_upload_after_sell')->name('digital-file-upload-after-sell')->middleware('seller_module:order_management');

            Route::post('update-deliver-info','OrderController@update_deliver_info')->name('update-deliver-info')->middleware('seller_module:order_management');
            Route::get('add-delivery-man/{order_id}/{d_man_id}', 'OrderController@add_delivery_man')->name('add-delivery-man')->middleware('seller_module:order_management');
            Route::get('export-order-data/{status}', 'OrderController@bulk_export_data')->name('order-bulk-export')->middleware('seller_module:order_management');
            Route::post('address-update', 'OrderController@address_update')->name('address-update')->middleware('seller_module:order_management');// update address from order details
            Route::post('send-invoice-email','OrderController@send_invoice_email')->name('send-invoice-email')->middleware('seller_module:order_management');

        });
        //pos management
        Route::group(['prefix' => 'pos', 'as' => 'pos.'], function () {
            Route::get('/', 'POSController@index')->name('index')->middleware('seller_module:pos_management');
            Route::get('quick-view', 'POSController@quick_view')->name('quick-view')->middleware('seller_module:pos_management');
            Route::post('variant_price', 'POSController@variant_price')->name('variant_price')->middleware('seller_module:pos_management');
            Route::post('add-to-cart', 'POSController@addToCart')->name('add-to-cart')->middleware('seller_module:pos_management');
            Route::post('remove-from-cart', 'POSController@removeFromCart')->name('remove-from-cart')->middleware('seller_module:pos_management');
            Route::post('cart-items', 'POSController@cart_items')->name('cart_items')->middleware('seller_module:pos_management');
            Route::post('update-quantity', 'POSController@updateQuantity')->name('updateQuantity')->middleware('seller_module:pos_management');
            Route::post('update-price', 'POSController@updatePrice')->name('updatePrice')->middleware('seller_module:pos_management');
            Route::post('empty-cart', 'POSController@emptyCart')->name('emptyCart')->middleware('seller_module:pos_management');
            Route::post('tax', 'POSController@update_tax')->name('tax')->middleware('seller_module:pos_management');
            Route::post('discount', 'POSController@update_discount')->name('discount')->middleware('seller_module:pos_management');
            Route::get('customers', 'POSController@get_customers')->name('customers')->middleware('seller_module:pos_management');
            Route::post('order', 'POSController@place_order')->name('order')->middleware('seller_module:pos_management');
            Route::get('orders', 'POSController@order_list')->name('orders')->middleware('seller_module:pos_management');
            Route::get('order-details/{id}', 'POSController@order_details')->name('order-details')->middleware('seller_module:pos_management');
            Route::post('digital-file-upload-after-sell', 'POSController@digital_file_upload_after_sell')->name('digital-file-upload-after-sell')->middleware('seller_module:pos_management');
            Route::get('invoice/{id}', 'POSController@generate_invoice')->middleware('seller_module:pos_management');
            Route::any('store-keys', 'POSController@store_keys')->name('store-keys')->middleware('seller_module:pos_management');
            Route::get('search-products','POSController@search_product')->name('search-products')->middleware('seller_module:pos_management');
            Route::get('order-bulk-export','POSController@bulk_export_data')->name('order-bulk-export')->middleware('seller_module:pos_management');


            Route::post('coupon-discount', 'POSController@coupon_discount')->name('coupon-discount')->middleware('seller_module:pos_management');
            Route::get('change-cart','POSController@change_cart')->name('change-cart')->middleware('seller_module:pos_management');
            Route::get('new-cart-id','POSController@new_cart_id')->name('new-cart-id')->middleware('seller_module:pos_management');
            Route::post('remove-discount','POSController@remove_discount')->name('remove-discount')->middleware('seller_module:pos_management');
            Route::get('clear-cart-ids','POSController@clear_cart_ids')->name('clear-cart-ids')->middleware('seller_module:pos_management');
            Route::get('get-cart-ids','POSController@get_cart_ids')->name('get-cart-ids')->middleware('seller_module:pos_management');

            Route::post('customer-store', 'POSController@customer_store')->name('customer-store')->middleware('seller_module:pos_management');
            Route::post('customer-edit', 'POSController@customer_edit')->name('customer-edit')->middleware('seller_module:pos_management');

            Route::post('customer-update', 'POSController@customer_update')->name('customer-update')->middleware('seller_module:pos_management');
            Route::post('view-all-hold-orders', 'POSController@view_all_hold_orders')->name('view-all-hold-orders')->middleware('seller_module:pos_management');
            Route::post('cancel-customer-order', 'POSController@cancel_customer_order')->name('cancel-customer-order')->middleware('seller_module:pos_management');
            Route::post('send-invoice-email','POSController@send_invoice_email')->name('send-invoice-email')->middleware('seller_module:pos_management');
            Route::post('test-email-configuration','POSController@test_email_configuration')->name('test-email-configuration')->middleware('seller_module:pos_management');
        });

        // Customer Management
        Route::group(['prefix' => 'customer', 'as' => 'customer.', 'middleware' => ['seller_module:customer_management']], function () {
            Route::get('list', 'CustomerController@list')->name('list');
            Route::get('view/{id}', 'CustomerController@view')->name('view');
            Route::get('add-new', 'CustomerController@add_new')->name('add-new');
            Route::post('add-new', 'CustomerController@store')->name('store');
            Route::get('edit/{id}', 'CustomerController@edit')->name('edit');
            Route::put('update/{id}', 'CustomerController@update')->name('update');
            Route::post('status', 'CustomerController@status')->name('status');
            Route::delete('delete/{id}', 'CustomerController@delete')->name('delete');
            Route::get('export', 'CustomerController@export')->name('export');
            Route::get('all-credit-transactions', 'CustomerController@allCreditTransactions')->name('all-credit-transactions');
        });

        // Customer Credit Management
        Route::group(['prefix' => 'customer-credit', 'as' => 'customer-credit.', 'middleware' => ['seller_module:customer_management']], function () {
            Route::get('{customer_id}', 'CustomerCreditController@index')->name('index');
            Route::get('{customer_id}/give-credit', 'CustomerCreditController@giveCreditForm')->name('give-credit-form');
            Route::post('{customer_id}/give-credit', 'CustomerCreditController@giveCredit')->name('give-credit');
            Route::get('{customer_id}/transactions', 'CustomerCreditController@transactions')->name('transactions');
            Route::post('cancel/{credit_id}', 'CustomerCreditController@cancelCredit')->name('cancel');
            Route::get('{customer_id}/settle-payment', 'CustomerCreditController@settlePaymentForm')->name('settle-payment-form');
            Route::post('{customer_id}/settle-payment', 'CustomerCreditController@settlePayment')->name('settle-payment');
            Route::get('all-credits', 'CustomerCreditController@allCredits')->name('all-credits');
            Route::get('export-credits', 'CustomerCreditController@exportCredits')->name('export-credits');
        });

        //Product Reviews

        Route::group(['prefix' => 'reviews', 'as' => 'reviews.', 'middleware' => ['seller_module:product_management']], function () {
            Route::get('list', 'ReviewsController@list')->name('list');
            Route::get('export', 'ReviewsController@export')->name('export')->middleware('actch');
            Route::get('status/{id}/{status}', 'ReviewsController@status')->name('status');

        });

        // Messaging - Only for sellers
        Route::group(['prefix' => 'messages', 'as' => 'messages.', 'middleware' => ['seller_only']], function () {
            Route::get('/chat/{type}', 'ChattingController@chat')->name('chat');
            Route::get('/ajax-message-by-user', 'ChattingController@ajax_message_by_user')->name('ajax-message-by-user');
            Route::post('/ajax-seller-message-store', 'ChattingController@ajax_seller_message_store')->name('ajax-seller-message-store');
            Route::post('/ajax-seller-notification-view', 'ChattingController@ajax_seller_notification_view')->name('ajax-seller-notification-view');
        });


        // profile

        Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {
            Route::get('view', 'ProfileController@view')->name('view');
            Route::get('update/{id}', 'ProfileController@edit')->name('update');
            Route::post('update/{id}', 'ProfileController@update');
            Route::post('settings-password', 'ProfileController@settings_password_update')->name('settings-password');

            Route::get('bank-edit/{id}', 'ProfileController@bank_edit')->name('bankInfo');
            Route::post('bank-update/{id}', 'ProfileController@bank_update')->name('bank_update');

        });
        Route::group(['prefix' => 'shop', 'as' => 'shop.'], function () {
            Route::get('view', 'ShopController@view')->name('view');
            Route::get('edit/{id}', 'ShopController@edit')->name('edit');
            Route::post('update/{id}', 'ShopController@update')->name('update');
            Route::post('vacation-add/{id}', 'ShopController@vacation_add')->name('vacation-add');
            Route::post('temporary-close', 'ShopController@temporary_close')->name('temporary-close');

            Route::post('order-settings/update', 'ShopController@order_settings')->name('order-settings');
        });

        Route::group(['prefix' => 'withdraw', 'as' => 'withdraw.'], function () {
            Route::post('request', 'WithdrawController@w_request')->name('request');
            Route::delete('close/{id}', 'WithdrawController@close_request')->name('close');
            Route::get('method-list', 'WithdrawController@method_list')->name('method-list');
        });

        Route::group(['prefix' => 'business-settings', 'as' => 'business-settings.', 'middleware' => ['seller_only']], function () {

            Route::group(['prefix' => 'shipping-method', 'as' => 'shipping-method.'], function () {
                Route::get('add', 'ShippingMethodController@index')->name('add');
                Route::post('add', 'ShippingMethodController@store');
                Route::get('edit/{id}', 'ShippingMethodController@edit')->name('edit');
                Route::put('update/{id}', 'ShippingMethodController@update')->name('update');
                Route::post('delete', 'ShippingMethodController@delete')->name('delete');
                Route::post('status-update', 'ShippingMethodController@status_update')->name('status-update');
            });

            Route::group(['prefix' => 'shipping-type', 'as' => 'shipping-type.'], function () {
                Route::post('store', 'ShippingTypeController@store')->name('store');
            });
            Route::group(['prefix' => 'category-shipping-cost', 'as' => 'category-shipping-cost.'], function () {
                Route::post('store', 'CategoryShippingCostController@store')->name('store');
            });

            Route::group(['prefix' => 'withdraw', 'as' => 'withdraw.'], function () {
                Route::get('list', 'WithdrawController@list')->name('list');
                Route::get('cancel/{id}', 'WithdrawController@close_request')->name('cancel');
                Route::post('status-filter', 'WithdrawController@status_filter')->name('status-filter');
            });

        });

        Route::group(['prefix' => 'delivery-man', 'as' => 'delivery-man.', 'middleware' => ['seller_only']], function () {
            Route::get('add', 'DeliveryManController@index')->name('add');
            Route::post('store', 'DeliveryManController@store')->name('store');
            Route::get('list', 'DeliveryManController@list')->name('list');
            Route::get('preview/{id}', 'DeliveryManController@preview')->name('preview');
            Route::get('edit/{id}', 'DeliveryManController@edit')->name('edit');
            Route::post('update/{id}', 'DeliveryManController@update')->name('update');
            Route::delete('delete/{id}', 'DeliveryManController@delete')->name('delete');
            Route::post('search', 'DeliveryManController@search')->name('search');
            Route::post('status-update', 'DeliveryManController@status')->name('status-update');
            Route::get('earning-statement/{id}', 'DeliveryManController@earning_statement')->name('earning-statement');
            Route::get('collect-cash/{id}', 'DeliveryManCashCollectController@collect_cash')->name('collect-cash');
            Route::post('cash-receive/{id}', 'DeliveryManCashCollectController@cash_receive')->name('cash-receive');
            Route::get('withdraw-list', 'DeliverymanWithdrawController@withdraw')->name('withdraw-list');
            Route::get('withdraw-list-export', 'DeliverymanWithdrawController@export')->name('withdraw-list-export');
            Route::post('status-filter', 'DeliverymanWithdrawController@status_filter')->name('status-filter');
            Route::get('withdraw-view/{withdraw_id}', 'DeliverymanWithdrawController@withdraw_view')->name('withdraw-view');
            Route::post('withdraw-status/{id}', 'DeliverymanWithdrawController@withdrawStatus')->name('withdraw_status');

            Route::get('order-history-log/{id}', 'DeliveryManController@order_history_log')->name('order-history-log');
            Route::get('order-wise-earning/{id}', 'DeliveryManController@order_wise_earning')->name('order-wise-earning');
            Route::get('ajax-order-status-history/{order}', 'DeliveryManController@ajax_order_status_history')->name('ajax-order-status-history');

            Route::group(['prefix' => 'emergency-contact', 'as' => 'emergency-contact.'], function (){
                Route::get('/', 'EmergencyContactController@emergency_contact')->name('index');
                Route::post('add', 'EmergencyContactController@add')->name('add');
                Route::post('ajax-status-change', 'EmergencyContactController@ajax_status_change')->name('ajax-status-change');
                Route::delete('destroy', 'EmergencyContactController@destroy')->name('destroy');
            });

            Route::get('rating/{id}', 'DeliveryManController@rating')->name('rating');
        });

        // Seller Employee Management - Only for sellers
        Route::group(['prefix' => 'custom-role', 'as' => 'custom-role.', 'middleware' => ['seller_module:employee_management']], function () {
            Route::get('create', 'SellerRoleController@create')->name('create');
            Route::post('create', 'SellerRoleController@store')->name('store');
            Route::get('update/{id}', 'SellerRoleController@edit')->name('update');
            Route::post('update/{id}', 'SellerRoleController@update')->name('update');
            Route::post('employee-role-status', 'SellerRoleController@employee_role_status_update')->name('employee-role-status');
            Route::post('delete', 'SellerRoleController@delete')->name('delete');
        });

        Route::group(['prefix' => 'employee', 'as' => 'employee.', 'middleware' => ['seller_module:employee_management']], function () {
            Route::get('add-new', 'SellerEmployeeController@add_new')->name('add-new');
            Route::post('add-new', 'SellerEmployeeController@store')->name('store');
            Route::get('list', 'SellerEmployeeController@list')->name('list');
            Route::get('view/{id}', 'SellerEmployeeController@view')->name('view');
            Route::get('update/{id}', 'SellerEmployeeController@edit')->name('update');
            Route::post('update/{id}', 'SellerEmployeeController@update')->name('update');
            Route::post('status', 'SellerEmployeeController@status')->name('status');
        });
        
        // Test routes for debugging permissions
        Route::group(['prefix' => 'test', 'as' => 'test.'], function () {
            Route::get('permissions', 'TestPermissionController@testPermissions')->name('permissions');
            Route::get('module/{module}', 'TestPermissionController@testModulePermission')->name('module');
            Route::get('debug-auth', 'TestPermissionController@debugAuth')->name('debug-auth');
        });
        
        // Test protected routes
        Route::get('test-product', 'TestPermissionController@testProduct')->middleware('seller_module:product_management')->name('test.product');
        Route::get('test-order', 'TestPermissionController@testOrder')->middleware('seller_module:order_management')->name('test.order');
        Route::get('test-coupon', 'TestPermissionController@testCoupon')->middleware('seller_module:promotion_management')->name('test.coupon');
        Route::get('test-pos', 'TestPermissionController@testPos')->middleware('seller_module:pos_management')->name('test.pos');
    });

});
