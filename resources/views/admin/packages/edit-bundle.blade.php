<!--begin::Modal content-->
<style>
    .eb-modal .modal-content { border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
    .eb-modal-header { background: linear-gradient(135deg, #14232b 0%, #2f6f8a 50%, #2f6f8a 100%); padding: 20px 28px; position: relative; overflow: hidden; }
    .eb-modal-header::before { content: ''; position: absolute; top: -50%; right: -10%; width: 200px; height: 200px; border-radius: 50%; background: rgba(255,255,255,0.04); pointer-events: none; }
    .eb-modal-header-top { display: flex; align-items: center; justify-content: space-between; }
    .eb-modal-title { color: #fff; font-size: 1.15rem; font-weight: 700; margin: 0; letter-spacing: 0.3px; }
    .eb-modal-close { background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.15); color: #fff; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; }
    .eb-modal-close:hover { background: rgba(255,255,255,0.25); }
    .eb-modal-body { padding: 24px 28px; background: #fff; }
    .eb-modal-body .alert { border-radius: 8px; font-size: 13px; padding: 10px 16px; border: none; }
    .eb-modal-body .alert-danger { background: #FEF2F2; color: #991B1B; }
    .eb-modal-body .alert-success { background: #F0FDF4; color: #166534; }
    .eb-section { background: #f4f9fb; border: 1px solid #e3f0f5; border-radius: 12px; padding: 20px; margin-bottom: 20px; }
    .eb-section-title { font-size: 13px; font-weight: 700; color: #14232b; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
    .eb-section-title::before { content: ''; width: 4px; height: 16px; background: linear-gradient(180deg, #2f6f8a, #3f7f99); border-radius: 2px; }
    .eb-modal-body label { font-size: 12px; font-weight: 600; color: #2f6f8a; text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 6px; }
    .eb-modal-body .form-control, .eb-modal-body .form-control-solid { border: 1px solid #c6dee8; border-radius: 8px; font-size: 13px; padding: 9px 14px; transition: border-color 0.2s, box-shadow 0.2s; background: #fff; }
    .eb-modal-body .form-control:focus, .eb-modal-body .form-control-solid:focus { border-color: #2f6f8a; box-shadow: 0 0 0 3px rgba(47,111,138,0.12); outline: none; }
    .eb-modal-body .select2-container--default .select2-selection--single { border: 1px solid #c6dee8; border-radius: 8px; height: 38px; }
    .eb-modal-body .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 38px; font-size: 13px; color: #14232b; padding-left: 14px; }
    .eb-modal-body .select2-container--default .select2-selection--single .select2-selection__arrow { height: 38px; }
    .eb-btn-add { background: linear-gradient(135deg, #3f7f99, #4f8ca6); border: none; border-radius: 8px; padding: 9px 24px; font-weight: 600; font-size: 13px; color: #14232b; transition: all 0.3s; cursor: pointer; }
    .eb-btn-add:hover { background: linear-gradient(135deg, #2f6f8a, #3f7f99); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(63,127,153,0.3); color: #14232b; }
    .eb-table { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid #e3f0f5; border-radius: 10px; overflow: hidden; }
    .eb-table thead th { background: #f4f9fb; color: #2f6f8a; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; padding: 12px 14px; border-bottom: 2px solid #e3f0f5; white-space: nowrap; }
    .eb-table tbody td { padding: 10px 14px; font-size: 13px; color: #14232b; border-bottom: 1px solid #e3f0f5; }
    .eb-table tbody tr:last-child td { border-bottom: none; }
    .eb-table tbody tr:hover { background: #f8fbfc; }
    .eb-summary { background: linear-gradient(135deg, #f4f9fb 0%, #f4f9fb 100%); border: 1px solid #e3f0f5; border-radius: 12px; padding: 20px; margin-top: 20px; }
    .eb-history { margin-top: 24px; }
    .eb-history-title { font-size: 14px; font-weight: 700; color: #14232b; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
    .eb-history-title::before { content: ''; width: 4px; height: 16px; background: linear-gradient(180deg, #3f7f99, #2f6f8a); border-radius: 2px; }
    .eb-footer { display: flex; align-items: center; justify-content: center; gap: 12px; padding-top: 20px; margin-top: 8px; border-top: 2px solid #e3f0f5; }
    .eb-btn-cancel { background: #fff; border: 1px solid #c6dee8; border-radius: 8px; padding: 10px 28px; font-weight: 600; font-size: 13px; color: #2f6f8a; transition: all 0.2s; cursor: pointer; }
    .eb-btn-cancel:hover { background: #f4f9fb; border-color: #2f6f8a; }
    .eb-btn-save { background: linear-gradient(135deg, #2f6f8a, #2f6f8a); border: none; border-radius: 8px; padding: 10px 32px; font-weight: 600; font-size: 13px; color: #fff; transition: all 0.3s; cursor: pointer; }
    .eb-btn-save:hover { background: linear-gradient(135deg, #1f3d4a, #2f6f8a); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,90,112,0.3); color: #fff; }
</style>
<div class="modal-content eb-modal">
    <div class="eb-modal-header" id="kt_modal_password_header">
        <div class="eb-modal-header-top">
            <h2 class="eb-modal-title">Edit Bundle</h2>
            <div class="eb-modal-close popup-close"
                 data-kt-users-modal-action="close">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </div>
        </div>
    </div>
    <div class="eb-modal-body scroll-y">
        <div id="edit_duplicateErr" class="alert alert-danger display-hide" style="display: none;">
            <button class="close" data-close="alert"></button>
            Duplicate record found, please select another one.
        </div>
        <div id="edit_successMessage" class="alert alert-success display-hide" style="display: none;">
            <button class="close" data-close="alert"></button>
            Plan successfully created
        </div>
        <div id="edit_inputfieldMessage" class="alert alert-danger display-hide" style="display: none;">
            <button class="close" data-close="alert"></button>
            Kindly enter required fields or you enter wrong value.
        </div>
        <div id="edit_wrongMessage" class="alert alert-danger display-hide" style="display: none;">
            <button class="close" data-close="alert"></button>
            Something went wrong!
        </div>
        <div id="edit_consume" class="alert alert-danger display-hide" style="display: none;">
            <button class="close" data-close="alert"></button>
            This plan includes a service that is consumed and cannot be deleted.
        </div>
        <div id="edit_percentageMessage" class="alert alert-danger display-hide" style="display: none;">
            <button class="close" data-close="alert"></button>
            Your discount limit exceeded.
        </div>
        <div id="edit_AlreadyExitMessage" class="alert alert-danger display-hide" style="display: none;">
            <button class="close" data-close="alert"></button>
            Unable to enter same service with different price.
        </div>
        <div id="casesetteled" class="alert alert-danger display-hide" style="display: none;">
            <button class="close" data-close="alert"></button>
            This plan is settled out and cannot accommodate any additional treatments.
        </div>
        <div id="casesetteledamount" class="alert alert-danger display-hide" style="display: none;">
            <button class="close" data-close="alert"></button>
            This plan is settled out and cannot receive any further payments.
        </div>
        <div id="edit_datanotexist" class="alert alert-danger display-hide" style="display: none;">
            <button class="close" data-close="alert"></button>
            That center not have any service.
        </div>
        <div id="edit_DiscountRange" class="alert alert-danger" style="display: none;">
            <button class="close" data-close="alert"></button>
            Your discount limit exceeded.
        </div>

        <form id="update_plane_form">
            <input type="hidden" name="random_id_1" id="edit_bundle_random_id_1" class="form-control">
            <input type="hidden" name="random_id" id="edit_bundle_random_id" class="form-control">
            <input type="hidden" name="slug" id="edit_bundle_slug" class="form-control">
            <input type="hidden" id="edit_bundle_parent_id" name="parent_id">
            <input type="hidden" id="edit_bundle_location_id" name="location_id">
            <input type="hidden" name="slug_1" id="edit_bundle_slug_1" class="form-control">
            <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_discounts_scroll" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header" data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">

                <div class="eb-section">
                    <div class="eb-section-title">Patient & Appointment</div>
                    <div class="form-group">
                        <div class="row">
                            <div class="fv-row col-md-2 mt-2 select2-search">
                                <label class="required fw-bold fs-6 mb-2 pl-0">Patient Name</label>
                                <h3 id="edit-bundle-patient-name" style="font-size: 15px; font-weight: 700; color: #14232b; margin: 0;"></h3>
                            </div>
                            <div class="fv-row col-md-2 mt-2 d-none">
                                <label class="required fw-bold fs-6 mb-2 pl-0">Membership </label>
                                <h4 id="edit-bundle-membership-name" style="font-size:14px; color: #14232b; margin: 0;"></h4>
                            </div>
                            <div class="fv-row col-md-3 mt-2">
                                <label class="required fw-bold fs-6 mb-2 pl-0">Location</label>
                                <h3 id="edit-bundle-location-name" style="font-size: 15px; font-weight: 700; color: #14232b; margin: 0;"></h3>
                            </div>

                            <div class="fv-row col-md-4 mt-2">
                                <label class="required fw-bold fs-6 mb-2 pl-0">Appointment <span class="text text-danger">*</span></label>
                                <select id="edit_bundle_appointment_id" onchange="checkAppointmentVal()" class="form-control form-control-solid mb-3 mb-lg-0 select2" name="appointment_id" required>
                                    <option value="">Select Appointment</option>
                                </select>
                                <small class="text-danger error-class"><b id='edit_bundle_appointment_id_error' class="error-msg"></b></small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="eb-section">
                    <div class="eb-section-title">Service Details</div>
                    <div class="form-group">
                        <div class="row">
                            <div class="fv-row col-md-4 mt-2">
                                <label class="required fw-bold fs-6 mb-2 pl-0">Services <span class="text text-danger">*</span></label>
                                <select id="edit_bundle_service_id" onchange="editServiceDiscount($(this));" class="form-control form-control-solid mb-3 mb-lg-0 select2" name="service_id">
                                    <option value="">Select Service</option>
                                </select>
                                <small class="text-danger error-class"><b id='edit_bundle_service_id_error' class="error-msg"></b></small>
                            </div>

                            <div class="fv-row col-md-3 mt-2">
                                <label class="required fw-bold fs-6 mb-2 pl-0">Price</label>
                                <div class="blockui input-spinner" style="display: none; background: transparent; box-shadow: none; position: absolute;margin-top: 28px;margin-left: 15%;">
                                    <span>Please wait...</span>
                                    <span>
                                        <div class="spinner spinner-primary"></div>
                                    </span>
                                </div>
                                <input type="text" readonly name="net_amount_1" class="form-control" id="edit_bundle_net_amount_1">
                            </div>
                            <div class="fv-row col-md-3 mt-2" id="edit_bundle_sold_by_div">
                                <label class="required fw-bold fs-6 mb-2 pl-0">Sold By <span class="text text-danger">*</span></label>
                                <select  id="edit_bundle_sold_by" class="form-control form-control-solid mb-3 mb-lg-0 select2" name="sold_by">
                                    <option value="">Select </option>
                                </select>
                                <small class="text-danger ml-1 mt-1"><b id="edit_bundle_sold_by_errorr" class="create-plan-error"></b></small>
                            </div>
                            <div class="fv-row col-md-2 mt-2">
                                <div class="text-center" style="margin-top: 24px;">
                                    <button type="button" id="EditBundlePackage" class="eb-btn-add spinner-button-edit-add">
                                        <span class="indicator-label">+ Add</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive add_center_target_table" style="margin-bottom: 16px;">
                    <table id="edit_centre_target_location" class="eb-table">
                        <thead>
                            <tr>
                                <th>Service Name</th>
                                <th>Regular Price</th>
                                <th>Amount</th>
                                <th>Tax </th>
                                <th>Total.</th>
                                <th>Sold By</th>
                                <!-- <th>Is Consumed</th> -->
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody id="edit_bundle_plan_services">
                            
                        </tbody>
                    </table>
                </div>

                <div class="eb-summary">
                    <div class="eb-section-title">Payment Summary</div>
                    <div class="form-group">
                        <div class="row">
                            <div class="fv-row col-md-3 mt-2">
                                <label class="required fw-bold fs-6 mb-2 pl-0">Total </label>
                                <input type="text" id="edit_bundle_package_total_1" readonly class="form-control" name="package_total_1" value="0" style="font-weight: 700; color: #14232b; font-size: 15px;">
                            </div>

                            <div class="fv-row col-md-3 mt-2">
                                <label class="required fw-bold fs-6 mb-2 pl-0">Payment Mode <span class="text text-danger"></span></label>
                                <select id="edit_bundle_payment_mode_id" class="form-control form-control-solid mb-3 mb-lg-0 select2" name="payment_mode_id" onchange="checkpaymentMode()">
                                    <option value="">Select Payment Mode</option>
                                </select>
                                <small class="text-danger error-class"><b id='payment_mode_id' class="error-msg"></b></small>
                            </div>

                            <div class="fv-row col-md-3 mt-2">
                                <label class="required fw-bold fs-6 mb-2 pl-0">Cash Amount</label>
                                <input type="number" min="0" id="edit_bundle_cash_amount_1" class="form-control" value="0" name="cash_amount" disabled oninput="validity.valid||(value='');" disabled>
                                <small class="text-danger error-class"><b id='cash_amount_error' class="error-msg"></b></small>
                            </div>

                            <div class="fv-row col-md-3 mt-2">
                                <label class="required fw-bold fs-6 mb-2 pl-0">Cash Received Remain</label>
                                <input type="text" readonly min="0" name="total_price" value="0" class="form-control" id="edit_bundle_grand_total_1">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="eb-history">
            <div class="eb-history-title">Payment History</div>
            <div class="table-responsive">
                <table id="edit_bundle_plan_history" class="eb-table">
                    <thead>
                        <tr>
                            <th>Payment Mode</th>
                            <th>Cash Flow</th>
                            <th>Cash Amount</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody class="edit_bundle_plan_history">
                        <tr>
                            <td id="edit_bundle_payment_mode"></td>
                            <td id="edit_bundle_cash_flow"></td>
                            <td id="edit_bundle_cash_amount"></td>
                            <td id="edit_bundle_Created_at"></td>
                            <td id="edit_bundle_action"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <div class="eb-footer">
        <button type="button" class="eb-btn-cancel">Cancel</button>
        <button id="EditBundleFinal" type="button" class="eb-btn-save spinner-button-edit-save">
            <span class="indicator-label">Save</span>
        </button>
    </div>
</div>
<!--end::Modal content-->
