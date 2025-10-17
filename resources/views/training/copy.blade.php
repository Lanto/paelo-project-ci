@extends('layouts.app-bo')
@section('title', __('app.copy'))
@section('content')

    <script>
        function validateSelect() {
            let source = document.getElementById('source');
            let destination = document.getElementById('destination');
            let btn = document.getElementById('get-trainings');

            if (source.value !== "" && destination.value !== "") {
                btn.disabled = false;
            } else {
                btn.disabled = true;
            }
        }


        function httpGetTrainingsAsync(value) {
            let url = "{{ route('training.get-trainings', ['locale' => $locale]) }}" + "?company_id=" + value;
            // console.log(url);

            var xmlHttp = new XMLHttpRequest();
            xmlHttp.onreadystatechange = function() {
                if (xmlHttp.readyState == 4 && xmlHttp.status == 200)
                    showTrainings(xmlHttp.responseText);
            }

            xmlHttp.open("GET", url, true); // true for asynchronous 
            xmlHttp.send(null);
        }


        function showTrainings(data) {
            if (typeof data == 'undefined') {
                data = {};
            } else {
                data = JSON.parse(data);
            }
            let headers = ["id", "name", "category_id", "prefix"];
            let table = '<table class="table"><thead><tr>';
            table += `<th></th>`;
            table += `<th>{{ __('app.name') }}</th>`;
            table += `<th>{{ __('app.category') }}</th>`;
            table += `<th>{{ __('app.prefix') }}</th>`;
            table += '</tr></thead><tbody>';


            data.forEach(row => {
                table += '<tr>';
                headers.forEach(header => {
                    if (header == 'id') {
                        table +=
                            `<td><input type="checkbox" name="training_id[]" id="training_id" value="${row[header]}" onchange="check_selected()" /></td>`;
                    } else if (header == 'category_id') {
                        let cat = '';
                        switch (row[header]) {
                            case 1:
                                cat = "{{ __('app.online_training_evaluation') }}";
                                break;

                            case 2:
                                cat = "{{ __('app.online_reading_procedures') }}";
                                break;

                            case 3:
                                cat = "{{ __('app.interactive_apprentice_booklet') }}";
                                break;

                            case 4:
                                cat = "{{ __('app.interactive_survey') }}";
                                break;

                            case 5:
                                cat = "{{ __('app.personal_survey') }}";
                                break;

                            case 6:
                                cat = "{{ __('app.3d_inspection') }}";
                                break;

                            default:
                                break;
                        }
                        table += `<td>${cat}</td>`;
                    } else {
                        table += `<td>${row[header]}</td>`;
                    }
                });
                table += '</tr>';
            });
            table += '</tbody></table>';



            let list = document.getElementById("training-list");
            let sbmt_btn = document.getElementById("training-list-sbmt-row");
            list.style.display = "block";
            sbmt_btn.style.display = "block";
            list.innerHTML = table;
        }

        function check_selected() {
            let checked = false;
            let checkboxes = document.getElementById("copy_form").getElementsByTagName("input");
            for (var i = 0; i < checkboxes.length; i++) {
                if (checkboxes[i].type === "checkbox" && checkboxes[i].checked) {
                    // if (checkboxes[i].checked) {
                    checked = true;
                    break;
                }
            }
            if (checked) {
                document.getElementById("training-list-sbmt-button").disabled = false;
            } else {
                document.getElementById("training-list-sbmt-button").disabled = true;
            }
        }

        function submit_form() {
            let form = document.getElementById('copy_form');
            form.submit();
        }
    </script>

    <div class="main-content container-fluid">

        <div class="page-title text-center">
            <h3>{{ __('app.copy_trainings') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <!-- start Input Text Bold -->
            <div class="card w-100">
                <div class="card-body">
                    <section class="section">
                        <form action="{{ route('training.copy-handle', ['locale' => $locale]) }}" method="post"
                            enctype="multipart/form-data" id="copy_form" onsubmit="event.preventDefault();">
                            @csrf

                            <div class="row">
                                <div class="col-md-5">
                                    <h4>{{ __('app.source_company') }}</h4>
                                    <select name="source" id="source" class="form-control" onchange="validateSelect()">
                                        <option value="" selected>{{ __('app.select') }}</option>
                                        @foreach ($companies as $c)
                                            <option value={{ $c->id }}>{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2"></div>

                                <div class="col-md-5">
                                    <h4>{{ __('app.destination_company') }}</h4>
                                    <select name="destination" id="destination" class="form-control"
                                        onchange="validateSelect()">
                                        <option value="" selected>{{ __('app.select') }}</option>
                                        @foreach ($companies as $c)
                                            <option value={{ $c->id }}>{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <div class="row" style="margin-top: 20px;">
                                <div class="col-md-12 text-center">
                                    <button id="get-trainings" name="get-trainings"
                                        onclick="httpGetTrainingsAsync(document.getElementById('source').value)"
                                        class="btn btn-primary" disabled>{{ __('app.get_trainings') }}</button>
                                </div>
                            </div>
                            {{-- //////////////////////////////////////////////////////////////////////////////////////////////// --}}

                            <div class="row" id="training-list-container">
                                <div class="row" id="training-list" style="display: none"></div>
                                <div class="row" id="training-list-sbmt-row" style="display: none">
                                    <input type="submit" name="training-list-sbmt-button" id="training-list-sbmt-button"
                                        value="{{ __('app.copy_trainings') }}" class="form-control btn btn-success"
                                        onclick="submit_form()" disabled />
                                </div>

                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>

@endsection
