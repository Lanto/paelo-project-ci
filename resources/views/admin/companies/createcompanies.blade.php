<!-- full size modal create -->

<div id="primary-header-modal" class="modal fade" tabindex="-1" aria-labelledby="primary-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title text-white" id="primary-header-modalLabel">
                   {{__("company.create_companies")}}
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>  
            </div>
            <div class="modal-body">
                <div class="container" style="margin-top:20px;">
                    <div class="company-create">
                        <div class="company-form">
                            <form id="w0" action="{{route('companies.store',['locale' => app()->getLocale(), 'id' => $company->id])}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="is_parent_company" value="0"/>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group field-company-companyname required">
                                            <label class="control-label" for="company-companyname">{{__("company.company_name")}}</label>
                                            <input type="text" id="name" class="form-control" name="name" maxlength="255" aria-required="true" required>
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group login_code required">
                                            <label class="control-label" for="login_code">{{__("auth.login_code")}}</label>
                                            <input type="text" id="login_code" class="form-control" name="login_code" maxlength="20" required aria-required="true">
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group field-licenceSelect">
                                            <label class="control-label" for="licenceSelect">{{__("users.licence_type")}}</label>
                                            <select id="license_type" class="form-control" name="license_type" required>
                                                <option value="">{{__("other.select")}}...</option>
                                                <option value="0">LMS</option>
                                                <option value="1">TMDB</option>
                                            </select>
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group field-company-groupid">
                                            <label class="control-label" for="company-groupid">{{ __("company.group") }}</label>
                                            <select id="groupe_create_id" class="form-control" name="group_id" onchange="">
                                                <option value="">{{__("other.select")}} ...</option>
                                                @foreach($groups as $group)
                                                <option value="{{ $group->id }}" data-parent-company="{{ $group->parent_company->name }}">{{ $group->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group field-company-stripe_customer_id">
                                            <label class="control-label" for="company-stripe_customer_id">{{__("users.stripe_customer_id")}}</label>
                                            <input type="text" id="stripe_customer_id" class="form-control" name="stripe_customer_id" maxlength="64">
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group field-company-max_users">
                                            <label class="control-label" for="company-max_users">{{__("users.max_user_number")}}</label>
                                            <input type="integer" id="max_users" class="form-control" name="max_users" required>
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!--
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group field-company-display">
                                            <label class="control-label" for="company-display">{{__("users.display")}}</label>
                                            <select id="display" class="form-control" name="display">
                                                <option value="0">{{__("users.no")}}</option>
                                                <option value="1" selected>{{__("users.yes")}}</option>
                                            </select>
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="copyCompany">{{__("users.company_to_copy_paid_trainings_from")}}</label>
                                        <select id="companycopy" name="companycopy" class="block mt-1 w-full form-control">
                                            @foreach($companies as $company)
                                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                -->
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <label for="disabled">{{__("users.disabled")}}</label>
                                        <select id="disabled" name="disabled" class="block mt-1 w-full form-control">
                                            @foreach($disableds as $key => $val)
                                            <option value="{{ $key }}" {{ $key == 0 ? 'selected' : '' }}>{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label" for="parent-compnay-name">{{__("company.parent_company")}}</label>
                                            <input type="text" id="parent-compnay-name" class="form-control" disabled>
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group field-company-logo ">
                                            <label class="control-label" for="company-logo">{{__("users.upload_main_logo")}}</label>
                                            <input type="hidden" name="logo" value="">
                                            <input type="file" id="logo" class="form-control file-loading " name="logo" accept="image/*" data-krajee-fileinput="fileinput_4a53d875">
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group field-company-logo2">
                                            <label class="control-label" for="company-logo2">{{__("users.upload_secondary_logo")}}</label>
                                            <input type="hidden" name="logo2" value="">
                                            <input type="file" id="logo2" class="form-control file-loading" name="logo2" accept="image/*" data-krajee-fileinput="fileinput_4a53d875">
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                </div>
                                @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block" >{{__("app.close")}}</span>
                </button>
                <div class="form-group">
                    <button type="submit" id='create-company-button' class="btn btn-success">{{__("app.save")}}</button>
                </div>
            </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<!-- full size modal create -->

<div id="primary-header-modal-parent" class="modal fade" tabindex="-1" aria-labelledby="primary-header-modal-parentLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-warning text-white">
                <h4 class="modal-title text-white" id="primary-header-modal-parentLabel">
                   {{__("company.create_companies_parent")}}
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>  
            </div>
            <div class="modal-body">
                <div class="container" style="margin-top:20px;">
                    <div class="company-create">
                        <div class="company-form">
                            <form id="w0" action="{{route('companies.store',['locale' => app()->getLocale(), 'id' => $company->id])}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="is_parent_company" value="1"/>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group field-company-companyname required">
                                            <label class="control-label" for="company-companyname">{{__("company.company_name")}}</label>
                                            <input type="text" id="name" class="form-control" name="name" maxlength="255" aria-required="true" required>
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group login_code required">
                                            <label class="control-label" for="login_code">{{__("auth.login_code")}}</label>
                                            <input type="text" id="login_code" class="form-control" name="login_code" maxlength="20" required aria-required="true">
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group field-licenceSelect">
                                            <label class="control-label" for="licenceSelect">{{__("users.licence_type")}}</label>
                                            <select id="license_type" class="form-control" name="license_type" required>
                                                <option value="">{{__("other.select")}}...</option>
                                                <option value="0">LMS</option>
                                                <option value="1">TMDB</option>
                                            </select>
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group field-company-groupid">
                                            <label class="control-label" for="company-groupid">{{ __("company.group") }}</label>
                                            <select id="group_company_id" class="form-control" name="group_company_id" required>
                                                <option value="">{{__("other.select")}} ...</option>
                                                @foreach($groups as $group)
                                                <option value="{{ $group->id }}" data-parent="{{ $group->parent_company->name }}">{{ $group->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group field-company-stripe_customer_id">
                                            <label class="control-label" for="company-stripe_customer_id">{{__("users.stripe_customer_id")}}</label>
                                            <input type="text" id="stripe_customer_id" class="form-control" name="stripe_customer_id" maxlength="64">
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group field-company-max_users">
                                            <label class="control-label" for="company-max_users">{{__("users.max_user_number")}}</label>
                                            <input type="integer" id="max_users" class="form-control" name="max_users" required>
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                </div>

                                <!--
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group field-company-display">
                                            <label class="control-label" for="company-display">{{__("users.display")}}</label>
                                            <select id="display" class="form-control" name="display">
                                                <option value="0">{{__("users.no")}}</option>
                                                <option value="1" selected>{{__("users.yes")}}</option>
                                            </select>
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="copyCompany">{{__("users.company_to_copy_paid_trainings_from")}}</label>
                                        <select id="companycopy" name="companycopy" class="block mt-1 w-full form-control">
                                            @foreach($companies as $company)
                                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                -->

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <label for="disabled">{{__("users.disabled")}}</label>
                                        <select id="disabled" name="disabled" class="block mt-1 w-full form-control">
                                            @foreach($disableds as $key => $val)
                                            <option value="{{ $key }}" {{ $key == 0 ? 'selected' : '' }}>{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group field-company-logo ">
                                            <label class="control-label" for="company-logo">{{__("users.upload_main_logo")}}</label>
                                            <input type="hidden" name="logo" value="">
                                            <input type="file" id="logo" class="form-control file-loading " name="logo" accept="image/*" data-krajee-fileinput="fileinput_4a53d875">
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group field-company-logo2">
                                            <label class="control-label" for="company-logo2">{{__("users.upload_secondary_logo")}}</label>
                                            <input type="hidden" name="logo2" value="">
                                            <input type="file" id="logo2" class="form-control file-loading" name="logo2" accept="image/*" data-krajee-fileinput="fileinput_4a53d875">
                                            <div class="help-block"></div>
                                        </div>
                                    </div>
                                </div>
                                @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block" >{{__("app.close")}}</span>
                </button>
                <div class="form-group">
                    <button type="submit" id='create-company-button' class="btn btn-success">{{__("app.save")}}</button>
                </div>
            </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

