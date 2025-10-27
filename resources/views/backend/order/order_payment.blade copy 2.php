@extends('layouts.app')
@section('content')
    <style>
        .table-custom {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        .table-custom thead,
        .table-custom thead tr,
        .table-custom thead th {
            background-color: #4facfe !important;
            background-image: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            text-align: center !important;
            vertical-align: middle !important;
            padding: 12px 8px !important;
            border: none !important;
            font-size: 12px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            box-shadow: 0 4px 12px rgba(79, 172, 254, 0.3) !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2) !important;
            border-bottom: 3px solid #0dcaf0 !important;
        }
        .table-custom tbody td {
            vertical-align: middle;
            padding: 8px 5px;
            font-size: 12px;
            border-bottom: 1px solid #e9ecef;
        }
        .table-custom tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .input-table-field {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 12px;
        }
        .input-table-field:focus {
            outline: none;
            border-color: #4facfe;
            box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25);
        }
        .btn-add-row {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-add-row:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .btn-remove-row {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
        }
        .btn-remove-row:hover {
            background: #c82333;
        }
        .btn-submit-all {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .btn-submit-all:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 172, 254, 0.4);
        }
        .info-label {
            font-weight: 600;
            color: #6c757d;
            display: inline-block;
            min-width: 130px;
            font-size: 12px;
            text-transform: capitalize;
        }
        .info-value {
            color: #212529;
            font-weight: 500;
            font-size: 13px;
        }
        .data-row {
            line-height: 2.2;
            background: #ffffff;
        }
        .action-btn {
            border: none;
            background: #ffffff;
            padding: 8px 10px;
            margin: 0 3px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        .action-btn a {
            text-decoration: none;
        }
        .badge-amount {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-paid {
            background-color: #d1f2e8;
            color: #198754;
        }
        .badge-due {
            background-color: #ffe5e5;
            color: #dc3545;
        }
        .invoice-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            display: inline-block;
        }
        .sl-number {
            background: #e7f1ff;
            color: #0d6efd;
            font-weight: 700;
            font-size: 14px;
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        .section-divider {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 15px;
            margin: 30px 0 20px 0;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
        }
        @media (max-width: 768px) {
            .info-label {
                min-width: 100px;
                font-size: 11px;
            }
            .info-value {
                font-size: 12px;
            }
        }
        .alert {
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 20px;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .alert i {
            font-size: 20px;
            margin-right: 8px;
            vertical-align: middle;
        }
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border-left: 4px solid #28a745;
            color: #155724;
        }
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border-left: 4px solid #dc3545;
            color: #721c24;
        }
        /* Enhanced Payment Order List Styles */
        .payment-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }
        .payment-card:hover {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }
        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .invoice-number {
            color: white;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .status-badge-active {
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-badge-inactive {
            background: #ffc107;
            color: #000;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .card-body-custom {
            padding: 0;
        }
        .details-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }
        .customer-section, .supplier-section {
            padding: 20px;
            position: relative;
        }
        .customer-section {
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
            border-right: 2px solid #e9ecef;
        }
        .supplier-section {
            background: linear-gradient(135deg, #fff8f0 0%, #fff4e6 100%);
        }
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #495057;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
        }
        .section-title i {
            font-size: 18px;
            margin-right: 8px;
        }
        .info-group {
            margin-bottom: 15px;
            padding: 12px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .info-group-title {
            font-size: 11px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 0;
        }
        .info-label-new {
            font-size: 12px;
            color: #6c757d;
            font-weight: 500;
        }
        .info-value-new {
            font-size: 13px;
            color: #212529;
            font-weight: 600;
        }
        .amount-display {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
        }
        .amount-bdt {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #0277bd;
        }
        .amount-ringgit {
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
            color: #7b1fa2;
        }
        .amount-paid {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }
        .amount-due {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }
        .card-footer-custom {
            padding: 15px 20px;
            background: #f8f9fa;
            display: flex;
            justify-content: center;
            gap: 10px;
            border-top: 1px solid #e9ecef;
        }
        .action-btn-new {
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            color: white;
        }
        .action-btn-new:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .btn-delete {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }
        .btn-activate {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
        }
        .btn-deactivate {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            color: #000;
        }
        .list-header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
        }
        .list-header h4 {
            margin: 0;
            font-weight: 700;
            font-size: 22px;
            display: flex;
            align-items: center;
        }
        .list-header h4 i {
            margin-right: 12px;
            font-size: 26px;
        }
        @media (max-width: 992px) {
            .details-section {
                grid-template-columns: 1fr;
            }
            .customer-section {
                border-right: none;
                border-bottom: 2px solid #e9ecef;
            }
        }
    </style>
    <div class="container card border-top border-0 border-4 border-primary">
        <div class="row justify-content-center">
            <!-- Display Success/Error Messages -->
            @if(session('success'))
                <div class="col-lg-12">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bx bx-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="col-lg-12">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bx bx-error-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            <!-- Add New Payment Order Section -->
            @if($user_access->is_create==1)
            <div class="col-lg-12 mt-4">
                <div class="section-divider">
                    <i class="bx bx-plus-circle"></i> Add New Payment Orders
                </div>

                <form id="paymentOrderForm" method="POST" action="{{ route('payment-order-save-update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-bordered table-custom" id="paymentTable">
                            <thead>
                                <tr>
                                    <th style="white-space: nowrap;">SL</th>
                                    <th style="white-space: nowrap;">Customer<br>BDT Rate</th>
                                    <th style="white-space: nowrap;">Customer<br>Ringgit Rate</th>
                                    <th style="white-space: nowrap;">Supplier<br>BDT Rate</th>
                                    <th style="white-space: nowrap;">Supplier<br>Ringgit Rate</th>
                                    <th style="white-space: nowrap;">Customer<br>Total Ringgit</th>
                                    <th style="white-space: nowrap;">Customer<br>Total BDT</th>
                                    <th style="white-space: nowrap;">Supplier<br>Total Ringgit</th>
                                    <th style="white-space: nowrap;">Supplier<br>Total BDT</th>
                                    <th style="white-space: nowrap;">Select<br>Customer</th>
                                    <th style="white-space: nowrap;">Select<br>Supplier</th>
                                    <th style="white-space: nowrap;">Customer<br>Paid Amount</th>
                                    <th style="white-space: nowrap;">Supplier<br>Paid Amount</th>
                                    <th style="white-space: nowrap;">Customer<br>Due Amount</th>
                                    <th style="white-space: nowrap;">Supplier<br>Due Amount</th>
                                    <th style="white-space: nowrap;">Customer<br>Payment Method</th>
                                    <th style="white-space: nowrap;">Supplier<br>Payment Method</th>
                                    <th style="white-space: nowrap;">Customer<br>Account/Mobile</th>
                                    <th style="white-space: nowrap;">Supplier<br>Account/Mobile</th>
                                    <th style="white-space: nowrap;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="paymentTableBody">
                                <!-- Rows will be appended here -->
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="button" class="btn-add-row" id="addRowBtn">
                                <i class="bx bx-plus"></i> Add Row
                            </button>
                            <button type="submit" class="btn-submit-all ms-2">
                                <i class="bx bx-save"></i> Submit All Orders
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            @endif
            <!-- Payment Order List Section -->
            <div class="col-lg-12 mt-4">
                <div class="list-header">
                    <h4><i class="bx bx-list-ul"></i> Payment Order List</h4>
                </div>

                @forelse($order_info as $value)
                    <div class="payment-card">
                        <!-- Card Header with Invoice and Status -->
                        <div class="card-header-custom">
                            <div>
                                <span style="color: rgba(255,255,255,0.8); font-size: 12px; display: block; margin-bottom: 5px;">Invoice #</span>
                                <span class="invoice-number">{{ $value->invoice_no }}</span>
                            </div>
                            <div>
                                @if($value->status == 1)
                                    <span class="status-badge-active">Active</span>
                                @else
                                    <span class="status-badge-inactive">Inactive</span>
                                @endif
                            </div>
                        </div>

                        <!-- Card Body with Customer and Supplier Details -->
                        <div class="card-body-custom">
                            <div class="details-section">
                                <!-- Customer Section -->
                                <div class="customer-section">
                                    <div class="section-title">
                                        <i class="bx bx-user-circle"></i> Customer Details
                                    </div>

                                    <!-- Rate Information -->
                                    <div class="info-group">
                                        <div class="info-group-title">💱 Exchange Rates & Amounts</div>
                                        <div class="info-row">
                                            <span class="info-label-new">BDT Rate:</span>
                                            <span class="info-value-new">{{ $value->customer_bdt_rate }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">BDT Amount:</span>
                                            <span class="amount-display amount-bdt">৳ {{ number_format($value->customer_bdt_amount, 2) }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">Ringgit Rate:</span>
                                            <span class="info-value-new">{{ $value->customer_other_rate }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">Ringgit Amount:</span>
                                            <span class="amount-display amount-ringgit">RM {{ number_format($value->customer_other_amount, 2) }}</span>
                                        </div>
                                    </div>

                                    <!-- Payment Status -->
                                    <div class="info-group">
                                        <div class="info-group-title">💰 Payment Status</div>
                                        <div class="info-row">
                                            <span class="info-label-new">Paid Amount:</span>
                                            <span class="amount-display amount-paid">৳ {{ number_format($value->customer_paid_amount, 2) }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">Due Amount:</span>
                                            <span class="amount-display amount-due">৳ {{ number_format($value->customer_due_amount, 2) }}</span>
                                        </div>
                                    </div>

                                    <!-- Customer Info -->
                                    <div class="info-group">
                                        <div class="info-group-title">👤 Customer Information</div>
                                        <div class="info-row">
                                            <span class="info-label-new">Name:</span>
                                            <span class="info-value-new">{{ $value->customer_name }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">Account No:</span>
                                            <span class="info-value-new">{{ $value->customer_ac_no }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">Payment Method:</span>
                                            <span class="info-value-new" style="color: #0d6efd;">{{ $value->customer_method_name }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Supplier Section -->
                                <div class="supplier-section">
                                    <div class="section-title">
                                        <i class="bx bx-store"></i> Supplier Details
                                    </div>

                                    <!-- Rate Information -->
                                    <div class="info-group">
                                        <div class="info-group-title">💱 Exchange Rates & Amounts</div>
                                        <div class="info-row">
                                            <span class="info-label-new">BDT Rate:</span>
                                            <span class="info-value-new">{{ $value->supplier_bdt_rate }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">BDT Amount:</span>
                                            <span class="amount-display amount-bdt">৳ {{ number_format($value->supplier_bdt_amount, 2) }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">Ringgit Rate:</span>
                                            <span class="info-value-new">{{ $value->supplier_other_rate }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">Ringgit Amount:</span>
                                            <span class="amount-display amount-ringgit">RM {{ number_format($value->supplier_other_amount, 2) }}</span>
                                        </div>
                                    </div>

                                    <!-- Payment Status -->
                                    <div class="info-group">
                                        <div class="info-group-title">💰 Payment Status</div>
                                        <div class="info-row">
                                            <span class="info-label-new">Paid Amount:</span>
                                            <span class="amount-display amount-paid">৳ {{ number_format($value->supplier_paid_amount, 2) }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">Due Amount:</span>
                                            <span class="amount-display amount-due">৳ {{ number_format($value->supplier_due_amount, 2) }}</span>
                                        </div>
                                    </div>

                                    <!-- Supplier Info -->
                                    <div class="info-group">
                                        <div class="info-group-title">🏢 Supplier Information</div>
                                        <div class="info-row">
                                            <span class="info-label-new">Name:</span>
                                            <span class="info-value-new">{{ $value->supplier_name }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">Account No:</span>
                                            <span class="info-value-new">{{ $value->supplier_ac_no }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label-new">Payment Method:</span>
                                            <span class="info-value-new" style="color: #0d6efd;">{{ $value->supplier_method_name }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer with Actions -->
                        <div class="card-footer-custom">
                            @if($user_access->is_delete==1)
                                <a href="{{route('payment-order-delete',$value->id)}}" class="action-btn-new btn-delete">
                                    <i class="bx bx-trash"></i> Delete
                                </a>
                            @endif
                            
                            @if($value->status==1 && $user_access->is_approved==1)
                                <a href="{{route('payment-order-in-active',$value->id)}}" class="action-btn-new btn-deactivate">
                                    <i class="bx bx-x-circle"></i> Deactivate
                                </a>
                            @elseif($user_access->is_approved==1)
                                <a href="{{route('payment-order-active',$value->id)}}" class="action-btn-new btn-activate">
                                    <i class="bx bx-check-circle"></i> Activate
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info" role="alert">
                        <i class="bx bx-info-circle"></i> No payment orders found. Add your first payment order above!
                    </div>
                @endforelse
            </div>


        </div>
    </div>
    <script src="{{asset('backend/assets/js/jquery.min.js')}}"></script>
    <script>
        $(document).ready(function() {
            let rowCount = 0;

            // Rate and customer/supplier data from backend
            const rateInfo = @json($rate_info);
            const customerInfo = @json($customer_info);
            const supplierInfo = @json($supplier_info);
            const methodInfo = @json($method_info);

            // Function to generate select options for rates
            function generateRateOptions() {
                let bdtOptions = '<option value="0">-- Select --</option>';
                let ringgitOptions = '<option value="0">-- Select --</option>';

                rateInfo.forEach(function(rate) {
                    bdtOptions += `<option value="${rate.bdt_rate}">${rate.bdt_rate}</option>`;
                    ringgitOptions += `<option value="${rate.other_rate}">${rate.other_rate}</option>`;
                });

                return { bdt: bdtOptions, ringgit: ringgitOptions };
            }

            // Function to generate select options for customers
            function generateCustomerOptions() {
                let options = '<option value="0">-- Select --</option>';
                customerInfo.forEach(function(customer) {
                    options += `<option value="${customer.id}">${customer.customer_name}</option>`;
                });
                return options;
            }

            // Function to generate select options for suppliers
            function generateSupplierOptions() {
                let options = '<option value="0">-- Select --</option>';
                supplierInfo.forEach(function(supplier) {
                    options += `<option value="${supplier.id}">${supplier.supplier_name}</option>`;
                });
                return options;
            }

            // Function to generate select options for payment methods
            function generateMethodOptions() {
                let options = '<option value="0">-- Select --</option>';
                methodInfo.forEach(function(method) {
                    options += `<option value="${method.id}">${method.method_name}</option>`;
                });
                return options;
            }

            // Function to add a new row
            function addNewRow() {
                rowCount++;
                const rateOptions = generateRateOptions();
                const customerOptions = generateCustomerOptions();
                const supplierOptions = generateSupplierOptions();
                const methodOptions = generateMethodOptions();

                const newRow = `
                    <tr data-row="${rowCount}">
                        <td style="text-align: center; vertical-align: middle;">
                            <span class="sl-number">${rowCount}</span>
                        </td>
                        <td>
                            <select class="input-table-field customer-bdt-rate" name="customer_bdt_rate[]" data-row="${rowCount}">
                                ${rateOptions.bdt}
                            </select>
                        </td>
                        <td>
                            <select class="input-table-field customer-ringgit-rate" name="customer_ringgit_rate[]" data-row="${rowCount}">
                                ${rateOptions.ringgit}
                            </select>
                        </td>
                        <td>
                            <select class="input-table-field supplier-bdt-rate" name="supplier_bdt_rate[]" data-row="${rowCount}">
                                ${rateOptions.bdt}
                            </select>
                        </td>
                        <td>
                            <select class="input-table-field supplier-ringgit-rate" name="supplier_ringgit_rate[]" data-row="${rowCount}">
                                ${rateOptions.ringgit}
                            </select>
                        </td>
                        <td>
                            <input type="text" class="input-table-field customer-total-ringgit" name="customer_total_ringgit[]" data-row="${rowCount}" placeholder="0.00">
                        </td>
                        <td>
                            <input type="text" class="input-table-field customer-total-bdt" name="customer_total_bdt[]" data-row="${rowCount}" placeholder="0.00" readonly>
                        </td>
                        <td>
                            <input type="text" class="input-table-field supplier-total-ringgit" name="supplier_total_ringgit[]" data-row="${rowCount}" placeholder="0.00">
                        </td>
                        <td>
                            <input type="text" class="input-table-field supplier-total-bdt" name="supplier_total_bdt[]" data-row="${rowCount}" placeholder="0.00" readonly>
                        </td>
                        <td>
                            <select class="input-table-field select-customer" name="customer_id[]" data-row="${rowCount}">
                                ${customerOptions}
                            </select>
                        </td>
                        <td>
                            <select class="input-table-field select-supplier" name="supplier_id[]" data-row="${rowCount}">
                                ${supplierOptions}
                            </select>
                        </td>
                        <td>
                            <input type="text" class="input-table-field customer-paid-amount" name="customer_paid_amount[]" data-row="${rowCount}" placeholder="0.00">
                        </td>
                        <td>
                            <input type="text" class="input-table-field supplier-paid-amount" name="supplier_paid_amount[]" data-row="${rowCount}" placeholder="0.00">
                        </td>
                        <td>
                            <input type="text" class="input-table-field customer-due-amount" name="customer_due_amount[]" data-row="${rowCount}" placeholder="0.00" readonly>
                        </td>
                        <td>
                            <input type="text" class="input-table-field supplier-due-amount" name="supplier_due_amount[]" data-row="${rowCount}" placeholder="0.00" readonly>
                        </td>
                        <td>
                            <select class="input-table-field customer-payment-method" name="customer_payment_method[]" data-row="${rowCount}">
                                ${methodOptions}
                            </select>
                        </td>
                        <td>
                            <select class="input-table-field supplier-payment-method" name="supplier_payment_method[]" data-row="${rowCount}">
                                ${methodOptions}
                            </select>
                        </td>
                        <td>
                            <input type="text" class="input-table-field customer-account-no" name="customer_account_no[]" data-row="${rowCount}" placeholder="Account/Mobile">
                        </td>
                        <td>
                            <input type="text" class="input-table-field supplier-account-no" name="supplier_account_no[]" data-row="${rowCount}" placeholder="Account/Mobile">
                        </td>
                        <td style="text-align: center;">
                            <button type="button" class="btn-remove-row" data-row="${rowCount}">
                                <i class="bx bx-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;

                $('#paymentTableBody').append(newRow);
                attachRowEventListeners(rowCount);
            }

            // Function to attach event listeners to a specific row
            function attachRowEventListeners(rowNum) {
                const row = $(`tr[data-row="${rowNum}"]`);

                // Calculate Customer Total BDT when customer ringgit or rate changes
                row.find('.customer-total-ringgit, .customer-bdt-rate').on('input change', function() {
                    calculateCustomerBDT(rowNum);
                });

                // Calculate Supplier Total BDT when supplier ringgit or rate changes
                row.find('.supplier-total-ringgit, .supplier-bdt-rate').on('input change', function() {
                    calculateSupplierBDT(rowNum);
                });

                // Calculate Customer Due Amount when paid amount changes
                row.find('.customer-paid-amount').on('input', function() {
                    calculateCustomerDue(rowNum);
                });

                // Calculate Supplier Due Amount when paid amount changes
                row.find('.supplier-paid-amount').on('input', function() {
                    calculateSupplierDue(rowNum);
                });

                // Remove row event
                row.find('.btn-remove-row').on('click', function() {
                    row.remove();
                    updateRowNumbers();
                });
            }

            // Calculate Customer Total BDT Amount
            function calculateCustomerBDT(rowNum) {
                const row = $(`tr[data-row="${rowNum}"]`);
                const totalRinggit = parseFloat(row.find('.customer-total-ringgit').val()) || 0;
                const bdtRate = parseFloat(row.find('.customer-bdt-rate').val()) || 0;

                const totalBDT = totalRinggit * bdtRate;
                row.find('.customer-total-bdt').val(totalBDT.toFixed(2));

                // Recalculate due amount
                calculateCustomerDue(rowNum);
            }

            // Calculate Supplier Total BDT Amount
            function calculateSupplierBDT(rowNum) {
                const row = $(`tr[data-row="${rowNum}"]`);
                const totalRinggit = parseFloat(row.find('.supplier-total-ringgit').val()) || 0;
                const bdtRate = parseFloat(row.find('.supplier-bdt-rate').val()) || 0;

                const totalBDT = totalRinggit * bdtRate;
                row.find('.supplier-total-bdt').val(totalBDT.toFixed(2));

                // Recalculate due amount
                calculateSupplierDue(rowNum);
            }

            // Calculate Customer Due Amount
            function calculateCustomerDue(rowNum) {
                const row = $(`tr[data-row="${rowNum}"]`);
                const totalBDT = parseFloat(row.find('.customer-total-bdt').val()) || 0;
                const paidAmount = parseFloat(row.find('.customer-paid-amount').val()) || 0;

                const dueAmount = totalBDT - paidAmount;
                row.find('.customer-due-amount').val(dueAmount.toFixed(2));
            }

            // Calculate Supplier Due Amount
            function calculateSupplierDue(rowNum) {
                const row = $(`tr[data-row="${rowNum}"]`);
                const totalBDT = parseFloat(row.find('.supplier-total-bdt').val()) || 0;
                const paidAmount = parseFloat(row.find('.supplier-paid-amount').val()) || 0;

                const dueAmount = totalBDT - paidAmount;
                row.find('.supplier-due-amount').val(dueAmount.toFixed(2));
            }

            // Update row numbers after deletion
            function updateRowNumbers() {
                $('#paymentTableBody tr').each(function(index) {
                    $(this).find('.sl-number').text(index + 1);
                });
            }

            // Add row button click event
            $('#addRowBtn').on('click', function() {
                addNewRow();
            });

            // Add first row on page load
            addNewRow();

            // Form will use traditional POST submission with redirect
            // No AJAX needed - controller will handle redirect with flash messages
        });
    </script>
@endsection
