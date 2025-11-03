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
        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .info-label {
                min-width: 100px;
                font-size: 11px;
            }
            .info-value {
                font-size: 12px;
            }
        }

        /* Mobile Card Layout */
        .mobile-payment-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-top: 4px solid #4facfe;
            position: relative;
        }

        .mobile-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
        }

        .mobile-card-title {
            font-size: 18px;
            font-weight: 700;
            color: #495057;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .mobile-section {
            margin-bottom: 20px;
        }

        .mobile-section-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 15px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .mobile-section-title:hover {
            transform: translateX(5px);
        }

        .mobile-section-title.customer-section {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .mobile-section-title.supplier-section {
            background: linear-gradient(135deg, #ffa726 0%, #ff6f00 100%);
        }

        .mobile-section-title i {
            font-size: 20px;
        }

        .mobile-section-title .toggle-icon {
            margin-left: auto;
            transition: transform 0.3s ease;
        }

        .mobile-section-title.collapsed .toggle-icon {
            transform: rotate(180deg);
        }

        .mobile-section-content {
            padding: 0 5px;
        }

        .mobile-form-group {
            margin-bottom: 15px;
        }

        .mobile-form-label {
            display: block;
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .mobile-form-input,
        .mobile-form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #ffffff;
        }

        .mobile-form-input:focus,
        .mobile-form-select:focus {
            outline: none;
            border-color: #4facfe;
            box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
        }

        .mobile-form-input:read-only {
            background-color: #f8f9fa;
            cursor: not-allowed;
        }

        .mobile-row-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px dashed #e9ecef;
        }

        .mobile-btn-remove {
            flex: 1;
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .mobile-btn-remove:active {
            transform: scale(0.95);
        }

        .mobile-action-buttons {
            background: #ffffff;
            padding: 15px;
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
            z-index: 100;
            margin-top: 20px;
            border-radius: 12px;
        }

        .mobile-action-buttons .btn-add-row,
        .mobile-action-buttons .btn-submit-all {
            width: 100%;
            padding: 16px 20px;
            font-size: 16px;
            margin: 8px 0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            touch-action: manipulation;
        }

        /* Mobile viewport adjustments */
        @media (max-width: 992px) {
            .container {
                padding: 10px !important;
            }
            
            .section-divider {
                font-size: 14px;
                padding: 12px;
                margin: 20px 0 15px 0;
            }
            
            #mobileCardsContainer {
                padding-bottom: 20px;
            }
        }

        /* Smooth scrolling for mobile */
        @media (max-width: 992px) {
            html {
                scroll-behavior: smooth;
            }
        }

        .mobile-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        /* Hide desktop table on mobile, show cards */
        @media (max-width: 992px) {
            .desktop-table-view {
                display: none !important;
            }
            
            .mobile-card-view {
                display: block !important;
            }
        }

        /* Hide mobile cards on desktop, show table */
        @media (min-width: 993px) {
            .desktop-table-view {
                display: block !important;
            }
            
            .mobile-card-view {
                display: none !important;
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
        /* Row Click Styles */
        .clickable-row {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .clickable-row:hover {
            background-color: #f0f8ff !important;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        /* Modal Styles */
        .modal-header-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        .modal-header-gradient .btn-close {
            filter: brightness(0) invert(1);
        }
        .detail-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-left: 4px solid;
        }
        .detail-card.customer-card {
            border-left-color: #4facfe;
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
        }
        .detail-card.supplier-card {
            border-left-color: #ffa726;
            background: linear-gradient(135deg, #fff8f0 0%, #ffffff 100%);
        }
        .detail-title {
            font-size: 16px;
            font-weight: 700;
            color: #495057;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }
        .detail-title i {
            font-size: 22px;
            margin-right: 10px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-size: 13px;
            color: #6c757d;
            font-weight: 600;
        }
        .detail-value {
            font-size: 13px;
            color: #212529;
            font-weight: 600;
            text-align: right;
        }
        .amount-badge-modal {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
        }
        .status-badge-modal {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-active {
            background: #28a745;
            color: white;
        }
        .status-inactive {
            background: #ffc107;
            color: #000;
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
                    
                    <!-- Desktop Table View -->
                    <div class="desktop-table-view">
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
                    </div>

                    <!-- Mobile Card View -->
                    <div class="mobile-card-view" style="display: none;">
                        <div id="mobileCardsContainer">
                            <!-- Mobile cards will be appended here -->
                        </div>

                        <div class="mobile-action-buttons">
                            <button type="button" class="btn-add-row" id="addRowBtnMobile">
                                <i class="bx bx-plus"></i> Add New Payment Order
                            </button>
                            <button type="submit" class="btn-submit-all">
                                <i class="bx bx-save"></i> Submit All Orders
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            @endif
            <div class="col-lg-12">
                <h4 class="mb-3">Payment Order List <small style="font-size: 14px; color: #6c757d;">(Click row to view details)</small></h4>
            </div>
            <hr/>
            <div class="col-lg-12">
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-custom nowrap" style="width:100%">
                        <thead>
                        <tr>
                            <th style="white-space: nowrap;">SL</th>
                            <th style="white-space: nowrap;">Invoice No</th>
                            <th style="white-space: nowrap;">Customer</th>
                            <th style="white-space: nowrap;">Supplier</th>
                            <th style="white-space: nowrap;">Customer Amount</th>
                            <th style="white-space: nowrap;">Supplier Amount</th>
                            <th style="white-space: nowrap;">Status</th>
                            <th style="white-space: nowrap;">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($order_info as $value)
                            <tr class="clickable-row" 
                                data-id="{{$value->id}}"
                                data-invoice="{{$value->invoice_no}}"
                                data-status="{{$value->status}}"
                                data-customer-name="{{$value->customer_name}}"
                                data-customer-bdt-rate="{{$value->customer_bdt_rate}}"
                                data-customer-bdt-amount="{{$value->customer_bdt_amount}}"
                                data-customer-other-rate="{{$value->customer_other_rate}}"
                                data-customer-other-amount="{{$value->customer_other_amount}}"
                                data-customer-paid="{{$value->customer_paid_amount}}"
                                data-customer-due="{{$value->customer_due_amount}}"
                                data-customer-method="{{$value->customer_method_name}}"
                                data-customer-account="{{$value->customer_ac_no}}"
                                data-supplier-name="{{$value->supplier_name}}"
                                data-supplier-bdt-rate="{{$value->supplier_bdt_rate}}"
                                data-supplier-bdt-amount="{{$value->supplier_bdt_amount}}"
                                data-supplier-other-rate="{{$value->supplier_other_rate}}"
                                data-supplier-other-amount="{{$value->supplier_other_amount}}"
                                data-supplier-paid="{{$value->supplier_paid_amount}}"
                                data-supplier-due="{{$value->supplier_due_amount}}"
                                data-supplier-method="{{$value->supplier_method_name}}"
                                data-supplier-account="{{$value->supplier_ac_no}}">
                                <td style="text-align: center;">
                                    <span class="sl-number">{{ $loop->iteration }}</span>
                                </td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <span class="invoice-badge">{{ $value->invoice_no }}</span>
                                </td>
                                <td>
                                    <strong>{{ $value->customer_name }}</strong>
                                </td>
                                <td>
                                    <strong>{{ $value->supplier_name }}</strong>
                                </td>
                                <td>
                                    <span class="badge-amount" style="background: #e3f2fd; color: #0277bd;">৳ {{ number_format($value->customer_bdt_amount, 2) }}</span>
                                </td>
                                <td>
                                    <span class="badge-amount" style="background: #f3e5f5; color: #7b1fa2;">৳ {{ number_format($value->supplier_bdt_amount, 2) }}</span>
                                </td>
                                <td style="text-align: center;">
                                    @if($value->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Inactive</span>
                                    @endif
                                </td>
                                <td style="text-align: center; white-space: nowrap;" onclick="event.stopPropagation();">
                                @if($user_access->is_delete==1)
                                    <button class="action-btn" title="Delete" onclick="event.stopPropagation();">
                                        <a href="{{route('payment-order-delete',$value->id)}}">
                                            <i class="fadeIn animated bx bx-trash-alt" data-feather="trash-2" style="color: #dc3545;"></i>
                                        </a>
                                    </button>
                                @endif
                                @if($value->status==1 && $user_access->is_approved==1)
                                    <button class="action-btn" title="Deactivate" onclick="event.stopPropagation();">
                                        <a href="{{route('payment-order-in-active',$value->id)}}">
                                            <i class="fadeIn animated bx bx-comment-check" data-feather="check-square" style="color: #198754;"></i>
                                        </a>
                                    </button>
                                @elseif($user_access->is_approved==1)
                                    <button class="action-btn" title="Activate" onclick="event.stopPropagation();">
                                        <a href="{{route('payment-order-active',$value->id)}}">
                                            <i class="fadeIn animated bx bx-comment-x" data-feather="x-square" style="color: #ffc107;"></i>
                                        </a>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                        </tbody>
                        <tfoot>

                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Details Modal -->
            <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header modal-header-gradient">
                            <div>
                                <h5 class="modal-title" id="detailsModalLabel">
                                    <i class="bx bx-receipt"></i> Payment Order Details
                                </h5>
                                <small style="opacity: 0.9;">Invoice: <span id="modalInvoiceNo"></span></small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12 mb-3 text-center">
                                    <span id="modalStatus" class="status-badge-modal"></span>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Customer Details -->
                                <div class="col-md-6">
                                    <div class="detail-card customer-card">
                                        <div class="detail-title">
                                            <i class="bx bx-user-circle"></i> Customer Details
                                        </div>
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">Customer Name:</span>
                                            <span class="detail-value" id="modalCustomerName"></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Account No:</span>
                                            <span class="detail-value" id="modalCustomerAccount"></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Payment Method:</span>
                                            <span class="detail-value" id="modalCustomerMethod"></span>
                                        </div>
                                        
                                        <hr style="margin: 15px 0;">
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">BDT Rate:</span>
                                            <span class="detail-value" id="modalCustomerBdtRate"></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">BDT Amount:</span>
                                            <span class="detail-value">
                                                <span class="amount-badge-modal badge-amount" style="background: #e3f2fd; color: #0277bd;" id="modalCustomerBdtAmount"></span>
                                            </span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Ringgit Rate:</span>
                                            <span class="detail-value" id="modalCustomerRinggitRate"></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Ringgit Amount:</span>
                                            <span class="detail-value">
                                                <span class="amount-badge-modal badge-amount" style="background: #f3e5f5; color: #7b1fa2;" id="modalCustomerRinggitAmount"></span>
                                            </span>
                                        </div>
                                        
                                        <hr style="margin: 15px 0;">
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">Paid Amount:</span>
                                            <span class="detail-value">
                                                <span class="amount-badge-modal badge-paid" id="modalCustomerPaid"></span>
                                            </span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Due Amount:</span>
                                            <span class="detail-value">
                                                <span class="amount-badge-modal badge-due" id="modalCustomerDue"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Supplier Details -->
                                <div class="col-md-6">
                                    <div class="detail-card supplier-card">
                                        <div class="detail-title">
                                            <i class="bx bx-store"></i> Supplier Details
                                        </div>
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">Supplier Name:</span>
                                            <span class="detail-value" id="modalSupplierName"></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Account No:</span>
                                            <span class="detail-value" id="modalSupplierAccount"></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Payment Method:</span>
                                            <span class="detail-value" id="modalSupplierMethod"></span>
                                        </div>
                                        
                                        <hr style="margin: 15px 0;">
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">BDT Rate:</span>
                                            <span class="detail-value" id="modalSupplierBdtRate"></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">BDT Amount:</span>
                                            <span class="detail-value">
                                                <span class="amount-badge-modal badge-amount" style="background: #e3f2fd; color: #0277bd;" id="modalSupplierBdtAmount"></span>
                                            </span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Ringgit Rate:</span>
                                            <span class="detail-value" id="modalSupplierRinggitRate"></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Ringgit Amount:</span>
                                            <span class="detail-value">
                                                <span class="amount-badge-modal badge-amount" style="background: #f3e5f5; color: #7b1fa2;" id="modalSupplierRinggitAmount"></span>
                                            </span>
                                        </div>
                                        
                                        <hr style="margin: 15px 0;">
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">Paid Amount:</span>
                                            <span class="detail-value">
                                                <span class="amount-badge-modal badge-paid" id="modalSupplierPaid"></span>
                                            </span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Due Amount:</span>
                                            <span class="detail-value">
                                                <span class="amount-badge-modal badge-due" id="modalSupplierDue"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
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

            // Cache for last selected rates
            let lastSelectedRates = {
                customerBdt: '0',
                customerRinggit: '0',
                supplierBdt: '0',
                supplierRinggit: '0'
            };

            // Function to generate select options for rates with last selected value
            function generateRateOptions(selectedBdt = '0', selectedRinggit = '0') {
                let bdtOptions = '<option value="0">-- Select --</option>';
                let ringgitOptions = '<option value="0">-- Select --</option>';

                rateInfo.forEach(function(rate) {
                    const bdtSelected = rate.bdt_rate == selectedBdt ? 'selected' : '';
                    const ringgitSelected = rate.other_rate == selectedRinggit ? 'selected' : '';
                    bdtOptions += `<option value="${rate.bdt_rate}" ${bdtSelected}>${rate.bdt_rate}</option>`;
                    ringgitOptions += `<option value="${rate.other_rate}" ${ringgitSelected}>${rate.other_rate}</option>`;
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
                // Generate rate options with cached values
                const customerRateOptions = {
                    bdt: generateRateOptions(lastSelectedRates.customerBdt, '0').bdt,
                    ringgit: generateRateOptions('0', lastSelectedRates.customerRinggit).ringgit
                };
                const supplierRateOptions = {
                    bdt: generateRateOptions(lastSelectedRates.supplierBdt, '0').bdt,
                    ringgit: generateRateOptions('0', lastSelectedRates.supplierRinggit).ringgit
                };
                const customerOptions = generateCustomerOptions();
                const supplierOptions = generateSupplierOptions();
                const methodOptions = generateMethodOptions();

                // Desktop Table Row
                const newRow = `
                    <tr data-row="${rowCount}">
                        <td style="text-align: center; vertical-align: middle;">
                            <span class="sl-number">${rowCount}</span>
                        </td>
                        <td>
                            <select class="input-table-field customer-bdt-rate" name="customer_bdt_rate[]" data-row="${rowCount}">
                                ${customerRateOptions.bdt}
                            </select>
                        </td>
                        <td>
                            <select class="input-table-field customer-ringgit-rate" name="customer_ringgit_rate[]" data-row="${rowCount}">
                                ${customerRateOptions.ringgit}
                            </select>
                        </td>
                        <td>
                            <select class="input-table-field supplier-bdt-rate" name="supplier_bdt_rate[]" data-row="${rowCount}">
                                ${supplierRateOptions.bdt}
                            </select>
                        </td>
                        <td>
                            <select class="input-table-field supplier-ringgit-rate" name="supplier_ringgit_rate[]" data-row="${rowCount}">
                                ${supplierRateOptions.ringgit}
                            </select>
                        </td>
                        <td>
                            <input type="text" class="input-table-field customer-total-ringgit" name="customer_total_ringgit[]" data-row="${rowCount}" placeholder="0.00">
                        </td>
                        <td>
                            <input type="text" class="input-table-field customer-total-bdt" name="customer_total_bdt[]" data-row="${rowCount}" placeholder="0.00">
                        </td>
                        <td>
                            <input type="text" class="input-table-field supplier-total-ringgit" name="supplier_total_ringgit[]" data-row="${rowCount}" placeholder="0.00">
                        </td>
                        <td>
                            <input type="text" class="input-table-field supplier-total-bdt" name="supplier_total_bdt[]" data-row="${rowCount}" placeholder="0.00">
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

                // Mobile Card View
                const mobileCard = `
                    <div class="mobile-payment-card" data-row="${rowCount}">
                        <div class="mobile-card-header">
                            <div class="mobile-card-title">
                                <i class='bx bx-receipt'></i>
                                <span>Payment Order #${rowCount}</span>
                            </div>
                        </div>

                        <!-- Customer Section -->
                        <div class="mobile-section">
                            <div class="mobile-section-title customer-section">
                                <i class='bx bx-user-circle'></i>
                                <span>Customer Information</span>
                            </div>
                            <div class="mobile-section-content">
                                <div class="mobile-form-group">
                                    <label class="mobile-form-label">Select Customer</label>
                                    <select class="mobile-form-select select-customer" name="customer_id[]" data-row="${rowCount}">
                                        ${customerOptions}
                                    </select>
                                </div>

                                <div class="mobile-grid-2">
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">BDT Rate</label>
                                        <select class="mobile-form-select customer-bdt-rate" name="customer_bdt_rate[]" data-row="${rowCount}">
                                            ${customerRateOptions.bdt}
                                        </select>
                                    </div>
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">Ringgit Rate</label>
                                        <select class="mobile-form-select customer-ringgit-rate" name="customer_ringgit_rate[]" data-row="${rowCount}">
                                            ${customerRateOptions.ringgit}
                                        </select>
                                    </div>
                                </div>

                                <div class="mobile-grid-2">
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">Total Ringgit</label>
                                        <input type="text" class="mobile-form-input customer-total-ringgit" name="customer_total_ringgit[]" data-row="${rowCount}" placeholder="0.00">
                                    </div>
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">Total BDT</label>
                                        <input type="text" class="mobile-form-input customer-total-bdt" name="customer_total_bdt[]" data-row="${rowCount}" placeholder="0.00">
                                    </div>
                                </div>

                                <div class="mobile-grid-2">
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">Paid Amount</label>
                                        <input type="text" class="mobile-form-input customer-paid-amount" name="customer_paid_amount[]" data-row="${rowCount}" placeholder="0.00">
                                    </div>
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">Due Amount</label>
                                        <input type="text" class="mobile-form-input customer-due-amount" name="customer_due_amount[]" data-row="${rowCount}" placeholder="0.00" readonly>
                                    </div>
                                </div>

                                <div class="mobile-form-group">
                                    <label class="mobile-form-label">Payment Method</label>
                                    <select class="mobile-form-select customer-payment-method" name="customer_payment_method[]" data-row="${rowCount}">
                                        ${methodOptions}
                                    </select>
                                </div>

                                <div class="mobile-form-group">
                                    <label class="mobile-form-label">Account/Mobile Number</label>
                                    <input type="text" class="mobile-form-input customer-account-no" name="customer_account_no[]" data-row="${rowCount}" placeholder="Enter account or mobile number">
                                </div>
                            </div>
                        </div>

                        <!-- Supplier Section -->
                        <div class="mobile-section">
                            <div class="mobile-section-title supplier-section">
                                <i class='bx bx-store'></i>
                                <span>Supplier Information</span>
                            </div>
                            <div class="mobile-section-content">
                                <div class="mobile-form-group">
                                    <label class="mobile-form-label">Select Supplier</label>
                                    <select class="mobile-form-select select-supplier" name="supplier_id[]" data-row="${rowCount}">
                                        ${supplierOptions}
                                    </select>
                                </div>

                                <div class="mobile-grid-2">
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">BDT Rate</label>
                                        <select class="mobile-form-select supplier-bdt-rate" name="supplier_bdt_rate[]" data-row="${rowCount}">
                                            ${supplierRateOptions.bdt}
                                        </select>
                                    </div>
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">Ringgit Rate</label>
                                        <select class="mobile-form-select supplier-ringgit-rate" name="supplier_ringgit_rate[]" data-row="${rowCount}">
                                            ${supplierRateOptions.ringgit}
                                        </select>
                                    </div>
                                </div>

                                <div class="mobile-grid-2">
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">Total Ringgit</label>
                                        <input type="text" class="mobile-form-input supplier-total-ringgit" name="supplier_total_ringgit[]" data-row="${rowCount}" placeholder="0.00">
                                    </div>
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">Total BDT</label>
                                        <input type="text" class="mobile-form-input supplier-total-bdt" name="supplier_total_bdt[]" data-row="${rowCount}" placeholder="0.00">
                                    </div>
                                </div>

                                <div class="mobile-grid-2">
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">Paid Amount</label>
                                        <input type="text" class="mobile-form-input supplier-paid-amount" name="supplier_paid_amount[]" data-row="${rowCount}" placeholder="0.00">
                                    </div>
                                    <div class="mobile-form-group">
                                        <label class="mobile-form-label">Due Amount</label>
                                        <input type="text" class="mobile-form-input supplier-due-amount" name="supplier_due_amount[]" data-row="${rowCount}" placeholder="0.00" readonly>
                                    </div>
                                </div>

                                <div class="mobile-form-group">
                                    <label class="mobile-form-label">Payment Method</label>
                                    <select class="mobile-form-select supplier-payment-method" name="supplier_payment_method[]" data-row="${rowCount}">
                                        ${methodOptions}
                                    </select>
                                </div>

                                <div class="mobile-form-group">
                                    <label class="mobile-form-label">Account/Mobile Number</label>
                                    <input type="text" class="mobile-form-input supplier-account-no" name="supplier_account_no[]" data-row="${rowCount}" placeholder="Enter account or mobile number">
                                </div>
                            </div>
                        </div>

                        <!-- Remove Button -->
                        <div class="mobile-row-actions">
                            <button type="button" class="mobile-btn-remove btn-remove-row" data-row="${rowCount}">
                                <i class="bx bx-trash"></i>
                                Remove This Order
                            </button>
                        </div>
                    </div>
                `;

                $('#paymentTableBody').append(newRow);
                $('#mobileCardsContainer').append(mobileCard);
                attachRowEventListeners(rowCount);
            }

            // Function to attach event listeners to a specific row
            function attachRowEventListeners(rowNum) {
                const desktopRow = $(`tr[data-row="${rowNum}"]`);
                const mobileCard = $(`.mobile-payment-card[data-row="${rowNum}"]`);

                // Customer Total Ringgit input
                $(`[data-row="${rowNum}"].customer-total-ringgit`).on('input', function() {
                    const value = $(this).val();
                    // Sync both views
                    $(`[data-row="${rowNum}"].customer-total-ringgit`).val(value);
                    calculateCustomerBDT(rowNum);
                });

                // Customer Total BDT input
                $(`[data-row="${rowNum}"].customer-total-bdt`).on('input', function() {
                    const value = $(this).val();
                    // Sync both views
                    $(`[data-row="${rowNum}"].customer-total-bdt`).val(value);
                    calculateCustomerRinggit(rowNum);
                });

                // Customer BDT Rate change
                $(`[data-row="${rowNum}"].customer-bdt-rate`).on('change', function() {
                    const value = $(this).val();
                    // Cache the selected rate for next row
                    lastSelectedRates.customerBdt = value;
                    // Sync both views
                    $(`[data-row="${rowNum}"].customer-bdt-rate`).val(value);
                    
                    const ringgitVal = parseFloat($(`[data-row="${rowNum}"].customer-total-ringgit`).first().val()) || 0;
                    const bdtVal = parseFloat($(`[data-row="${rowNum}"].customer-total-bdt`).first().val()) || 0;
                    
                    if (ringgitVal > 0) {
                        calculateCustomerBDT(rowNum);
                    } else if (bdtVal > 0) {
                        calculateCustomerRinggit(rowNum);
                    }
                });

                // Customer Ringgit Rate change
                $(`[data-row="${rowNum}"].customer-ringgit-rate`).on('change', function() {
                    const value = $(this).val();
                    // Cache the selected rate for next row
                    lastSelectedRates.customerRinggit = value;
                    $(`[data-row="${rowNum}"].customer-ringgit-rate`).val(value);
                });

                // Supplier Total Ringgit input
                $(`[data-row="${rowNum}"].supplier-total-ringgit`).on('input', function() {
                    const value = $(this).val();
                    $(`[data-row="${rowNum}"].supplier-total-ringgit`).val(value);
                    calculateSupplierBDT(rowNum);
                });

                // Supplier Total BDT input
                $(`[data-row="${rowNum}"].supplier-total-bdt`).on('input', function() {
                    const value = $(this).val();
                    $(`[data-row="${rowNum}"].supplier-total-bdt`).val(value);
                    calculateSupplierRinggit(rowNum);
                });

                // Supplier BDT Rate change
                $(`[data-row="${rowNum}"].supplier-bdt-rate`).on('change', function() {
                    const value = $(this).val();
                    // Cache the selected rate for next row
                    lastSelectedRates.supplierBdt = value;
                    $(`[data-row="${rowNum}"].supplier-bdt-rate`).val(value);
                    
                    const ringgitVal = parseFloat($(`[data-row="${rowNum}"].supplier-total-ringgit`).first().val()) || 0;
                    const bdtVal = parseFloat($(`[data-row="${rowNum}"].supplier-total-bdt`).first().val()) || 0;
                    
                    if (ringgitVal > 0) {
                        calculateSupplierBDT(rowNum);
                    } else if (bdtVal > 0) {
                        calculateSupplierRinggit(rowNum);
                    }
                });

                // Supplier Ringgit Rate change
                $(`[data-row="${rowNum}"].supplier-ringgit-rate`).on('change', function() {
                    const value = $(this).val();
                    // Cache the selected rate for next row
                    lastSelectedRates.supplierRinggit = value;
                    $(`[data-row="${rowNum}"].supplier-ringgit-rate`).val(value);
                });

                // Customer Paid Amount
                $(`[data-row="${rowNum}"].customer-paid-amount`).on('input', function() {
                    const value = $(this).val();
                    $(`[data-row="${rowNum}"].customer-paid-amount`).val(value);
                    calculateCustomerDue(rowNum);
                });

                // Supplier Paid Amount
                $(`[data-row="${rowNum}"].supplier-paid-amount`).on('input', function() {
                    const value = $(this).val();
                    $(`[data-row="${rowNum}"].supplier-paid-amount`).val(value);
                    calculateSupplierDue(rowNum);
                });

                // Customer/Supplier Selects
                $(`[data-row="${rowNum}"].select-customer`).on('change', function() {
                    const value = $(this).val();
                    $(`[data-row="${rowNum}"].select-customer`).val(value);
                });

                $(`[data-row="${rowNum}"].select-supplier`).on('change', function() {
                    const value = $(this).val();
                    $(`[data-row="${rowNum}"].select-supplier`).val(value);
                });

                // Payment Methods
                $(`[data-row="${rowNum}"].customer-payment-method`).on('change', function() {
                    const value = $(this).val();
                    $(`[data-row="${rowNum}"].customer-payment-method`).val(value);
                });

                $(`[data-row="${rowNum}"].supplier-payment-method`).on('change', function() {
                    const value = $(this).val();
                    $(`[data-row="${rowNum}"].supplier-payment-method`).val(value);
                });

                // Account Numbers
                $(`[data-row="${rowNum}"].customer-account-no`).on('input', function() {
                    const value = $(this).val();
                    $(`[data-row="${rowNum}"].customer-account-no`).val(value);
                });

                $(`[data-row="${rowNum}"].supplier-account-no`).on('input', function() {
                    const value = $(this).val();
                    $(`[data-row="${rowNum}"].supplier-account-no`).val(value);
                });

                // Remove row event (works for both desktop and mobile)
                $(`[data-row="${rowNum}"].btn-remove-row`).on('click', function() {
                    desktopRow.remove();
                    mobileCard.remove();
                    updateRowNumbers();
                });
            }

            // Calculate Customer Total BDT Amount
            function calculateCustomerBDT(rowNum) {
                const totalRinggit = parseFloat($(`[data-row="${rowNum}"].customer-total-ringgit`).first().val()) || 0;
                const bdtRate = parseFloat($(`[data-row="${rowNum}"].customer-bdt-rate`).first().val()) || 0;

                if (bdtRate > 0 && totalRinggit > 0) {
                    const totalBDT = totalRinggit * bdtRate;
                    // Update both desktop and mobile views
                    $(`[data-row="${rowNum}"].customer-total-bdt`).val(totalBDT.toFixed(2));

                    // Recalculate due amount
                    calculateCustomerDue(rowNum);
                }
            }

            // Calculate Customer Total Ringgit Amount from BDT
            function calculateCustomerRinggit(rowNum) {
                const totalBDT = parseFloat($(`[data-row="${rowNum}"].customer-total-bdt`).first().val()) || 0;
                const bdtRate = parseFloat($(`[data-row="${rowNum}"].customer-bdt-rate`).first().val()) || 0;

                if (bdtRate > 0 && totalBDT > 0) {
                    const totalRinggit = totalBDT / bdtRate;
                    // Update both desktop and mobile views
                    $(`[data-row="${rowNum}"].customer-total-ringgit`).val(totalRinggit.toFixed(2));

                    // Recalculate due amount
                    calculateCustomerDue(rowNum);
                }
            }

            // Calculate Supplier Total BDT Amount
            function calculateSupplierBDT(rowNum) {
                const totalRinggit = parseFloat($(`[data-row="${rowNum}"].supplier-total-ringgit`).first().val()) || 0;
                const bdtRate = parseFloat($(`[data-row="${rowNum}"].supplier-bdt-rate`).first().val()) || 0;

                if (bdtRate > 0 && totalRinggit > 0) {
                    const totalBDT = totalRinggit * bdtRate;
                    // Update both desktop and mobile views
                    $(`[data-row="${rowNum}"].supplier-total-bdt`).val(totalBDT.toFixed(2));

                    // Recalculate due amount
                    calculateSupplierDue(rowNum);
                }
            }

            // Calculate Supplier Total Ringgit Amount from BDT
            function calculateSupplierRinggit(rowNum) {
                const totalBDT = parseFloat($(`[data-row="${rowNum}"].supplier-total-bdt`).first().val()) || 0;
                const bdtRate = parseFloat($(`[data-row="${rowNum}"].supplier-bdt-rate`).first().val()) || 0;

                if (bdtRate > 0 && totalBDT > 0) {
                    const totalRinggit = totalBDT / bdtRate;
                    // Update both desktop and mobile views
                    $(`[data-row="${rowNum}"].supplier-total-ringgit`).val(totalRinggit.toFixed(2));

                    // Recalculate due amount
                    calculateSupplierDue(rowNum);
                }
            }

            // Calculate Customer Due Amount
            function calculateCustomerDue(rowNum) {
                const totalBDT = parseFloat($(`[data-row="${rowNum}"].customer-total-bdt`).first().val()) || 0;
                const paidAmount = parseFloat($(`[data-row="${rowNum}"].customer-paid-amount`).first().val()) || 0;

                const dueAmount = totalBDT - paidAmount;
                // Update both desktop and mobile views
                $(`[data-row="${rowNum}"].customer-due-amount`).val(dueAmount.toFixed(2));
            }

            // Calculate Supplier Due Amount
            function calculateSupplierDue(rowNum) {
                const totalBDT = parseFloat($(`[data-row="${rowNum}"].supplier-total-bdt`).first().val()) || 0;
                const paidAmount = parseFloat($(`[data-row="${rowNum}"].supplier-paid-amount`).first().val()) || 0;

                const dueAmount = totalBDT - paidAmount;
                // Update both desktop and mobile views
                $(`[data-row="${rowNum}"].supplier-due-amount`).val(dueAmount.toFixed(2));
            }

            // Update row numbers after deletion
            function updateRowNumbers() {
                // Update desktop table row numbers
                $('#paymentTableBody tr').each(function(index) {
                    $(this).find('.sl-number').text(index + 1);
                });
                
                // Update mobile card numbers
                $('.mobile-payment-card').each(function(index) {
                    $(this).find('.mobile-card-title span').text('Payment Order #' + (index + 1));
                });
            }

            // Add row button click event (Desktop)
            $('#addRowBtn').on('click', function() {
                addNewRow();
            });

            // Add row button click event (Mobile)
            $('#addRowBtnMobile').on('click', function() {
                addNewRow();
                // Scroll to the new card on mobile
                setTimeout(function() {
                    const lastCard = $('.mobile-payment-card').last();
                    if (lastCard.length) {
                        lastCard[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }, 100);
            });

            // Add first row on page load
            addNewRow();

            // Form will use traditional POST submission with redirect
            // No AJAX needed - controller will handle redirect with flash messages
        });

        // Handle row click to show details modal
        $(document).ready(function() {
            $('.clickable-row').on('click', function() {
                const row = $(this);
                
                // Get all data attributes
                const invoiceNo = row.data('invoice');
                const status = row.data('status');
                
                const customerName = row.data('customer-name');
                const customerBdtRate = row.data('customer-bdt-rate');
                const customerBdtAmount = row.data('customer-bdt-amount');
                const customerOtherRate = row.data('customer-other-rate');
                const customerOtherAmount = row.data('customer-other-amount');
                const customerPaid = row.data('customer-paid');
                const customerDue = row.data('customer-due');
                const customerMethod = row.data('customer-method');
                const customerAccount = row.data('customer-account');
                
                const supplierName = row.data('supplier-name');
                const supplierBdtRate = row.data('supplier-bdt-rate');
                const supplierBdtAmount = row.data('supplier-bdt-amount');
                const supplierOtherRate = row.data('supplier-other-rate');
                const supplierOtherAmount = row.data('supplier-other-amount');
                const supplierPaid = row.data('supplier-paid');
                const supplierDue = row.data('supplier-due');
                const supplierMethod = row.data('supplier-method');
                const supplierAccount = row.data('supplier-account');
                
                // Populate modal header
                $('#modalInvoiceNo').text(invoiceNo);
                
                // Set status badge
                if (status == 1) {
                    $('#modalStatus').removeClass('status-inactive').addClass('status-active').text('Active');
                } else {
                    $('#modalStatus').removeClass('status-active').addClass('status-inactive').text('Inactive');
                }
                
                // Populate customer details
                $('#modalCustomerName').text(customerName);
                $('#modalCustomerAccount').text(customerAccount);
                $('#modalCustomerMethod').text(customerMethod);
                $('#modalCustomerBdtRate').text(customerBdtRate);
                $('#modalCustomerBdtAmount').text('৳ ' + parseFloat(customerBdtAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                $('#modalCustomerRinggitRate').text(customerOtherRate);
                $('#modalCustomerRinggitAmount').text('RM ' + parseFloat(customerOtherAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                $('#modalCustomerPaid').text('৳ ' + parseFloat(customerPaid).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                $('#modalCustomerDue').text('৳ ' + parseFloat(customerDue).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                
                // Populate supplier details
                $('#modalSupplierName').text(supplierName);
                $('#modalSupplierAccount').text(supplierAccount);
                $('#modalSupplierMethod').text(supplierMethod);
                $('#modalSupplierBdtRate').text(supplierBdtRate);
                $('#modalSupplierBdtAmount').text('৳ ' + parseFloat(supplierBdtAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                $('#modalSupplierRinggitRate').text(supplierOtherRate);
                $('#modalSupplierRinggitAmount').text('RM ' + parseFloat(supplierOtherAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                $('#modalSupplierPaid').text('৳ ' + parseFloat(supplierPaid).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                $('#modalSupplierDue').text('৳ ' + parseFloat(supplierDue).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                
                // Show modal
                $('#detailsModal').modal('show');
            });
        });
    </script>
@endsection
