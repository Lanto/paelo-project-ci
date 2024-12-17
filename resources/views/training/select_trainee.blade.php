@extends('layouts.app-bo')
@section('title', __('app.live_reading'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form id="thisForm">
                    @csrf
                    <div class="row mt-5">
                        <div class="col-lg-5">
                            <div class="row g-3">
                                <div class="col-md-4 px-0">
                                    <label class="form-label fw-bold">{{ __('app.department') }}</label>
                                    <select name="departments" id="departments" class="form-select select2">
                                        <option value="">{{ __('app.select_department') }}</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-5 px-0">
                                    <label class="form-label fw-bold">{{ __('app.subdepartment') }}</label>
                                    <select name="subdepartments" id="subdepartments" class="form-select select2">
                                        <option value="">{{ __('app.select_subdepartment') }}</option>
                                        @foreach($subdepartments as $subdepartment)
                                            <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 px-0">
                                    <label class="form-label fw-bold">{{ __('app.location') }}</label>
                                    <select name="locations" id="locations" class="form-select select2">
                                        <option value="">{{ __('app.select_location') }}</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12 px-0">
                                    <input type="text" name="search" class="form-control" placeholder="{{ __('app.search') }}" value="{{ $search ?? '' }}">
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6 text-center">
                                    <button type="submit" id="search" class="btn btn-primary w-75 shadow-sm" onclick="sendSubmit(this)">
                                        <i class="fas fa-search me-2"></i>{{ __('app.search') }}
                                    </button>
                                </div>
                                <div class="col-md-6 text-center">
                                    <button type="submit" id="reset" name="reset" value="reset" class="btn btn-success w-75 shadow-sm" onclick="sendSubmit(this)">
                                        <i class="fas fa-list me-2"></i>{{ __('app.show_full_list') }}
                                    </button>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('app.available_users') }}</label>
                                    <div class="mb-2">
                                        <input type="checkbox" id="selectAllAvailable" onclick="toggleAllAvailable()">
                                        <label for="selectAllAvailable">Select All</label>
                                    </div>
                                    <select name="available_users[]" id="available_users" class="form-select" multiple style="height:500px" onchange="user_selected()">
                                        @foreach($availUsers as $id => $name)
                                            <option value="{{ $id }}">{{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-2 text-center">
                            <div class="mt-5 pt-5">
                                <h4 class="fw-bold">{{ __('app.selected_users') }}</h4>
                                <h4 id="selected_users" class="text-primary">0</h4>
                            </div>

                            <button type="button" class="btn btn-success w-75 mt-4 shadow-sm" onclick="addParticipant()">
                                {{ __('app.add') }} <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                            
                            <button type="button" class="btn btn-danger w-75 mt-3 shadow-sm" onclick="removeParticipant()">
                                <i class="fas fa-arrow-left me-2"></i>{{ __('app.remove') }}
                            </button>
                            
                            <div id="reader" class="mt-4 w-100"></div>
                            
                            <input type="text" name="matriculeID" id="matriculeID" placeholder="QRCode scanner field" class="form-control text-center mt-3" autocomplete="off" autofocus>
                        </div>

                        <div class="col-lg-5">
                            {{-- <label class="form-label fw-bold">{{ __('app.users_in_group') }}: <span id="added_users">{{ count($members) }}</span></label> --}}
                            <div class="mb-2">
                                <input type="checkbox" id="selectAllMembers" onclick="toggleAllMembers()">
                                <label for="selectAllMembers">Select All</label>
                            </div>
                            <select name="live_members[]" id="live_members" class="form-select" multiple style="height:660px">
                                @foreach($members as $id => $name)
                                    <option value="{{ $id }}">
                                        <input type="checkbox" id="member_{{ $id }}" class="me-2">
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-lg-6 offset-lg-3">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('app.select_group_label') }}</label>
                                <select name="groupID" id="groupID" class="form-select" onchange="groupSelect(this)">
                                    <option value="">{{ __('app.select') }}</option>
                                    @foreach($userGroups as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-5 mb-3 text-center">
                        <div class="col-12">
                            <a href="{{ route('trainings.live_reading', ['locale' => app()->getLocale()]) }}" class="btn btn-info me-3 shadow-sm">
                                <i class="fas fa-arrow-circle-left me-2"></i>{{ __('app.back') }}
                            </a>

                            <button type="submit" id="proceed" name="proceed" value="proceed" class="btn btn-success shadow-sm" onclick="sendSubmit(this)">
                                <i class="fas fa-play me-2"></i>{{ __('app.start_live_reading') }}
                            </button>
                        </div>
                    </div>
                </form>

                <div id="snackbar"></div>

                <script src="https://unpkg.com/html5-qrcode"></script>

                <style>
                    #snackbar {
                        visibility: hidden;
                        min-width: 400px;
                        margin-left: -200px;
                        background-color: #28a745;
                        color: #fff;
                        text-align: center;
                        border-radius: 8px;
                        padding: 16px;
                        position: fixed;
                        z-index: 1050;
                        left: 50%;
                        bottom: 100px;
                        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
                    }

                    #snackbar.show {
                        visibility: visible;
                        -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
                        animation: fadein 0.5s, fadeout 0.5s 2.5s;
                    }

                    @-webkit-keyframes fadein {
                        from {bottom: 0; opacity: 0;}
                        to {bottom: 100px; opacity: 1;}
                    }

                    @keyframes fadein {
                        from {bottom: 0; opacity: 0;}
                        to {bottom: 100px; opacity: 1;}
                    }

                    @-webkit-keyframes fadeout {
                        from {bottom: 100px; opacity: 1;}
                        to {bottom: 0; opacity: 0;}
                    }

                    @keyframes fadeout {
                        from {bottom: 100px; opacity: 1;}
                        to {bottom: 0; opacity: 0;}
                    }

                    .select2-container .select2-selection--single {
                        height: 38px !important;
                    }

                    .select2-container--default .select2-selection--single .select2-selection__rendered {
                        line-height: 38px !important;
                    }

                    .select2-container--default .select2-selection--single .select2-selection__arrow {
                        height: 36px !important;
                    }
                </style>

                <script>
                    var lastResult, countResults = 0;
                    const form = document.getElementById('thisForm');
                    const codeScanner = document.getElementById('matriculeID');

                    function toggleAllAvailable() {
                        let list = document.getElementById('available_users');
                        let checked = document.getElementById('selectAllAvailable').checked;
                        for(let i = 0; i < list.options.length; i++) {
                            list.options[i].selected = checked;
                        }
                        user_selected();
                    }

                    function toggleAllMembers() {
                        let list = document.getElementById('live_members');
                        let checked = document.getElementById('selectAllMembers').checked;
                        for(let i = 0; i < list.options.length; i++) {
                            list.options[i].selected = checked;
                        }
                    }

                    function toast(data, success, duration) {
                        var x = document.getElementById("snackbar");
                        x.style.backgroundColor = success ? "#28a745" : "#6c757d";
                        x.innerText = data;
                        x.className = "show";
                        setTimeout(function(){ x.className = x.className.replace("show", ""); }, duration);
                    }

                    function user_selected(){
                        let selected = 0;
                        let list = document.getElementsByName('available_users[]');
                        list.forEach(function(item){
                            if(item.selected) {
                                selected++;
                            }
                        });
                        document.getElementById('selected_users').innerText = selected;
                    }

                    function scanSuccess(data, showToast){
                        let list = document.getElementById('available_users');
                        for(let i = 0; i < list.options.length; i++) {
                            let option = list.options[i];
                            if(option.value === data) {
                                option.selected = true;
                                addParticipant();
                                if(showToast) {
                                    toast(option.text + " {{ __('app.successfully_added') }}", true, 3000);
                                }
                                document.getElementById('selected_users').innerText++;
                                break;
                            }
                        }
                    }

                    function onScanSuccess(decodedText, decodedResult) {
                        let parts = decodedText.split("_");
                        let id = parts[0];

                        if (id !== lastResult) {
                            ++countResults;
                            lastResult = id;
                            scanSuccess(id, true);
                            document.getElementById('matriculeID').focus();
                        }
                    }

                    function onScanFailure(error) {
                        // Handle scan failure
                    }

                    let html5QrcodeScanner = new Html5QrcodeScanner(
                        "reader",
                        { 
                            fps: 5, 
                            qrbox: {width: 250, height: 250} 
                        },
                        false
                    );
                    
                    html5QrcodeScanner.render(onScanSuccess, onScanFailure);

                    function addParticipant(){
                        let availList = document.getElementById('available_users');
                        let liveList = document.getElementById('live_members');
                        
                        for(let i = availList.options.length-1; i >= 0; i--) {
                            let option = availList.options[i];
                            if(option.selected) {
                                liveList.add(option);
                                document.getElementById('selected_users').innerText--;
                                document.getElementById('added_users').innerText++;
                            }
                        }
                        document.getElementById('matriculeID').focus();
                    }

                    function removeParticipant(){
                        let availList = document.getElementById('available_users');
                        let liveList = document.getElementById('live_members');
                        
                        for(let i = liveList.options.length-1; i >= 0; i--) {
                            let option = liveList.options[i];
                            if(option.selected) {
                                availList.add(option);
                                document.getElementById('added_users').innerText--;
                            }
                        }
                        document.getElementById('matriculeID').focus();
                    }

                    function sendSubmit(el){
                        let liveList = document.getElementById('live_members');
                        for(let i = 0; i < liveList.options.length; i++) {
                            liveList.options[i].selected = true;
                        }

                        if(el.id == "reset"){
                            document.getElementById('departments').value = '';
                            document.getElementById('subdepartments').value = '';
                            document.getElementById('locations').value = '';
                        }
                    }

                    codeScanner.addEventListener('keypress', function(e) {
                        if (e.keyCode === 13) {
                            let parts = codeScanner.value.split("_");
                            let id = parts[0];
                            scanSuccess(id, true);
                            codeScanner.value = '';
                        }
                    });

                    form.addEventListener('keypress', function(e) {
                        if (e.keyCode === 13) {
                            e.preventDefault();
                        }
                    });

                    $('.select2').select2();
                </script>
            </div>
        </div>
    </section>
</div>

@endsection
