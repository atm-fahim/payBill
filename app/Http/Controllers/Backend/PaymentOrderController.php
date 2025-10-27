<?php

namespace App\Http\Controllers\Backend;

use App\Interfaces\Repo\Backend\CustomerPaymentRepo;
use App\Interfaces\Repo\Backend\CustomerRepo;
use App\Interfaces\Repo\Backend\PaymentMethodRepo;
use App\Interfaces\Repo\Backend\PaymentOrderRepo;
use App\Interfaces\Repo\Backend\RateRepo;
use App\Interfaces\Repo\Backend\SupplierPaymentRepo;
use App\Interfaces\Repo\Backend\SupplierRepo;
use App\Traits\UserAccessTraits;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Routing\Controller as BaseController;

class PaymentOrderController extends BaseController
{
    private $cusRepo;
    private $suppRepo;
    private $rateRepo;
    private $ordPmtRepo;
    private $pmtMtdRepo;

    use UserAccessTraits;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        CustomerRepo $cusRepo,
        SupplierRepo $suppRepo,
        RateRepo $rateRepo,
        PaymentOrderRepo $ordPmtRepo,
        PaymentMethodRepo $pmtMtdRepo,
    )
    {
        $this->middleware('auth');
        $this->cusRepo = $cusRepo;
        $this->suppRepo = $suppRepo;
        $this->rateRepo = $rateRepo;
        $this->ordPmtRepo = $ordPmtRepo;
        $this->pmtMtdRepo = $pmtMtdRepo;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $userAccessData         = $this->userAccessFunction();
        $customerInfo           = $this->cusRepo->withoutDeletingData();
        $supplierInfo           = $this->suppRepo->withoutDeletingData();
//        $rateBdtInfo               = $this->rateRepo->getRateInfoByCurrency('BDT');
        $rateInfo               = $this->rateRepo->withoutDeletingData();
        $paymentMethodInfo      = $this->pmtMtdRepo->withoutDeletingData();
        $orderPaymentInfo    = $this->ordPmtRepo->paymentOrderInfo();

        return view('backend.order.order_payment')
            ->with('customer_info', $customerInfo)
            ->with('supplier_info', $supplierInfo)
            ->with('method_info', $paymentMethodInfo)
            ->with('order_info', $orderPaymentInfo)
            ->with('rate_info', $rateInfo)
            ->with('user_access',$userAccessData);
    }

    public function saveUpdate(Request $request)
    {
        // dd($request->all());
        try {
            // Check if request has arrays (multiple rows in flat array format)
            $customerBdtRate = $request->input('customer_bdt_rate', []);

            if (is_array($customerBdtRate) && count($customerBdtRate) > 0) {
                // Handle multiple rows submission (data comes as flat arrays)
                $savedCount = 0;
                $errors = [];

                // Get all field arrays
                $customerBdtRates           = $request->input('customer_bdt_rate', []);
                $customerRinggitRates       = $request->input('customer_ringgit_rate', []);
                $supplierBdtRates           = $request->input('supplier_bdt_rate', []);
                $supplierRinggitRates       = $request->input('supplier_ringgit_rate', []);
                $customerTotalRinggits      = $request->input('customer_total_ringgit', []);
                $customerTotalBdts          = $request->input('customer_total_bdt', []);
                $supplierTotalRinggits      = $request->input('supplier_total_ringgit', []);
                $supplierTotalBdts          = $request->input('supplier_total_bdt', []);
                $customerIds                = $request->input('customer_id', []);
                $supplierIds                = $request->input('supplier_id', []);
                $customerPaidAmounts        = $request->input('customer_paid_amount', []);
                $supplierPaidAmounts        = $request->input('supplier_paid_amount', []);
                $customerDueAmounts         = $request->input('customer_due_amount', []);
                $supplierDueAmounts         = $request->input('supplier_due_amount', []);
                $customerPaymentMethods     = $request->input('customer_payment_method', []);
                $supplierPaymentMethods     = $request->input('supplier_payment_method', []);
                $customerAccountNos         = $request->input('customer_account_no', []);
                $supplierAccountNos         = $request->input('supplier_account_no', []);

                // Loop through each row index
                $rowCount = count($customerBdtRates);

                for ($i = 0; $i < $rowCount; $i++) {
                    // Reconstruct data for each row
                    $data = [
                        'customer_id'                   => $customerIds[$i] ?? 0,
                        'supplier_id'                   => $supplierIds[$i] ?? 0,
                        'customer_bdt_rate'             => $customerBdtRates[$i] ?? 0.00,
                        'customer_bdt_amount'           => $customerTotalBdts[$i] ?? 0.00,
                        'customer_other_rate'           => $customerRinggitRates[$i] ?? 0.00,
                        'customer_other_amount'         => $customerTotalRinggits[$i] ?? 0.00,
                        'customer_paid_amount'          => $customerPaidAmounts[$i] ?? 0.00,
                        'customer_due_amount'           => $customerDueAmounts[$i] ?? 0.00,
                        'customer_payment_method_id'    => $customerPaymentMethods[$i] ?? 0,
                        'customer_ac_no'                => $customerAccountNos[$i] ?? '',
                        'customer_due_pay_amount'       => 0.00,
                        'supplier_bdt_rate'             => $supplierBdtRates[$i] ?? 0.00,
                        'supplier_bdt_amount'           => $supplierTotalBdts[$i] ?? 0.00,
                        'supplier_other_rate'           => $supplierRinggitRates[$i] ?? 0.00,
                        'supplier_other_amount'         => $supplierTotalRinggits[$i] ?? 0.00,
                        'supplier_paid_amount'          => $supplierPaidAmounts[$i] ?? 0.00,
                        'supplier_due_amount'           => $supplierDueAmounts[$i] ?? 0.00,
                        'supplier_payment_method_id'    => $supplierPaymentMethods[$i] ?? 0,
                        'supplier_ac_no'                => $supplierAccountNos[$i] ?? '',
                        'supplier_due_pay_amount'       => 0.00,
                        'invoice_no'                    => $this->random_token(),
                        'branch_id'                     => auth()->user()->branch_id,
                    ];

                    // Skip rows where both customer and supplier are not selected
//                    if (($data['customer_id'] == 0 || $data['customer_id'] == '0') &&
//                        ($data['supplier_id'] == 0 || $data['supplier_id'] == '0')) {
//                        continue;
//                    }

                    // Save each row
                    try {
                        $this->ordPmtRepo->save($data);
                        $savedCount++;
                    } catch (\Exception $e) {
                        $errors[] = "Row " . ($i + 1) . ": " . $e->getMessage();
                    }
                }

                if ($savedCount > 0) {
                    return redirect('payment-order')->with('success', "{$savedCount} payment order(s) have been successfully saved.");
                } else {
                    $errorMsg = 'No valid payment orders to save. Please fill in at least customer or supplier information.';
                    if (!empty($errors)) {
                        $errorMsg .= ' Errors: ' . implode(', ', $errors);
                    }
                    return redirect('payment-order')->with('error', $errorMsg);
                }
            } else {
                return redirect('payment-order')->with('error', 'No payment data received.');
            }
        } catch (\Exception $e) {
            return redirect('payment-order')->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $supplierData = $this->ordPmtRepo->findById($id);
        echo json_encode($supplierData);
    }

    public function active($id)
    {
        $this->ordPmtRepo->update($id, ['status' => 1]);
        return redirect('payment-order');
    }

    public function inActive($id)
    {
        $this->ordPmtRepo->update($id, ['status' => 0]);
        return redirect('payment-order');
    }

    public function delete($id)
    {
        $this->ordPmtRepo->update($id, ['status' => 9]);
        return redirect('payment-order');
    }
}
