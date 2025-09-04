@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card mb-6">
            <div class="row">
                <div class="card-header border-bottom col-md-6 col-sm-6">
                    <h5 class="card-title mb-0">Edit Doctor</h5>
                </div>
                <div class="card-header border-bottom col-md-6 col-sm-6 d-grid d-md-flex justify-content-md-end">
                    <a href="{{ route('doctorList') }}">
                        <button class="btn btn-sm btn-primary" type="button">
                            <span>Doctors List
                        </button>
                    </a>
                </div>
            </div>
            <form class="card-body" method="POST" action="{{ route('addUpdateDoctor', $doctorData->token) }}"
                enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="row g-6">
                    <div class="col-md-6">
                        <label class="form-label">Name<font color="red"> *</font></label>
                        <input type="text" name="name" value="{{ old('name', $doctorData->name) }}"
                            class="form-control" />
                        @error('name')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Password<font color="red"> *</font></label>
                        <input type="password" name="password" class="form-control" />
                        @error('password')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Mobile No<font color="red"> </font></label>
                        <input type="text" name="mobile" value="{{ old('mobile', $doctorData->mobile) }}"
                            class="form-control" readonly />
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">E-mail<font color="red"> *</font></label>
                        <input type="text" name="email" value="{{ old('email', $doctorData->email) }}"
                            class="form-control" />
                        @error('email')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Address<font color="red"> </font></label>
                        <textarea name="address" id="" cols="30" rows="3" class="form-control">{{ old('address', $doctorData->address) }}</textarea>
                        @error('address')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">PAN No.<font color="red"> </font></label>
                        <input type="text" name="pan_no" value="{{ old('pan_no', $doctorData->pan_no) }}"
                            class="form-control" />
                        @error('pan_no')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6 select2-primary">
                        <label class="form-label">State<font color="red"> </font></label>
                        <select name="state" id="state" class="select2 form-select">
                            <option value="">Select State</option>
                            @foreach ($states as $row)
                                <option value="{{ $row->state_id }}"
                                    {{ old('state', $doctorData->state) == $row->state_id ? 'selected' : '' }}>
                                    {{ $row->state_name }}</option>
                            @endforeach
                        </select>
                        @error('state')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6 select2-primary">
                        <label class="form-label">City<font color="red"> </font></label>
                        <select name="city" id="city" class="select2 form-select">
                            <option value="">Select city</option>
                        </select>
                        @error('city')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>


                    <div class="col-md-6 select2-primary">
                        <label class="form-label">Profession<font color="red"> </font></label>
                        <select name="profession" id="profession" class="select2 form-select">
                            <option value="">Select Profession</option>
                            @foreach ($professions as $row)
                                <option value="{{ $row->id }}"
                                    {{ old('profession', $doctorData->profession) == $row->id ? 'selected' : '' }}>
                                    {{ $row->name }}</option>
                            @endforeach
                        </select>
                        @error('profession')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>


                    <div class="col-md-6 select2-primary">
                        <label class="form-label">Specialty<font color="red"> </font></label>
                        <select name="specialty" id="specialty" class="select2 form-select">
                            <option value="">Select Specialty</option>
                        </select>
                        @error('specialty')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>


                    <div class="col-md-6 select2-primary">
                        <label class="form-label">Diploma<font color="red"> </font></label>
                        <select name="diploma" class="select2 form-select">
                            <option value="DA" {{ old('diploma', $doctorData->diploma) == 'DA' ? 'selected' : '' }}>DA
                            </option>
                            <option value="DPH"{{ old('diploma', $doctorData->diploma) == 'DPH' ? 'selected' : '' }}>
                                DPH</option>
                            <option value="DVD"{{ old('diploma', $doctorData->diploma) == 'DVD' ? 'selected' : '' }}>
                                DVD</option>
                            <option value="DORL"{{ old('diploma', $doctorData->diploma) == 'DORL' ? 'selected' : '' }}>
                                DORL</option>
                            <option value="DFM"{{ old('diploma', $doctorData->diploma) == 'DFM' ? 'selected' : '' }}>
                                DFM</option>
                            <option
                                value="D Ortho"{{ old('diploma', $doctorData->diploma) == 'D Ortho' ? 'selected' : '' }}>
                                D Ortho</option>
                            <option value="DOMS"{{ old('diploma', $doctorData->diploma) == 'DOMS' ? 'selected' : '' }}>
                                DOMS</option>
                            <option value="DGO"{{ old('diploma', $doctorData->diploma) == 'DGO' ? 'selected' : '' }}>
                                DGO</option>
                            <option value="DCP"{{ old('diploma', $doctorData->diploma) == 'DCP' ? 'selected' : '' }}>
                                DCP</option>
                            <option value="DPM"{{ old('diploma', $doctorData->diploma) == 'DPM' ? 'selected' : '' }}>
                                DPM</option>
                            <option value="DTCD"{{ old('diploma', $doctorData->diploma) == 'DTCD' ? 'selected' : '' }}>
                                DTCD</option>
                            <option value="DMRD"{{ old('diploma', $doctorData->diploma) == 'DMRD' ? 'selected' : '' }}>
                                DMRD</option>
                            <option value="DMRT"{{ old('diploma', $doctorData->diploma) == 'DMRT' ? 'selected' : '' }}>
                                DMRT</option>
                            <option value="DTMH"{{ old('diploma', $doctorData->diploma) == 'DTMH' ? 'selected' : '' }}>
                                DTMH</option>
                        </select>
                        @error('diploma')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6 select2-primary">
                        <label class="form-label">Superspeciality<font color="red"> </font></label>
                        <select name="superspeciality" class="select2 form-select">
                            <option value="">Select Superspeciality</option>
                            <option value="MCH"
                                {{ old('superspeciality', $doctorData->superspeciality) == 'MCH' ? 'selected' : '' }}>MCH
                            </option>
                            <option value="DM"
                                {{ old('superspeciality', $doctorData->superspeciality) == 'DM' ? 'selected' : '' }}>DM
                            </option>
                        </select>
                        @error('superspeciality')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6 select2-primary">
                        <label class="form-label">Degree<font color="red"> </font></label>
                        <select name="degree" class="select2 form-select">
                            <option value="">Select Degree</option>
                            <option value="MBBS" {{ old('degree', $doctorData->degree) == 'MBBS' ? 'selected' : '' }}>
                                MBBS</option>
                            <option value="DM/DNB" {{ old('degree', $doctorData->degree) == 'DM/DNB' ? 'selected' : '' }}>
                                DM/DNB
                            </option>
                            <option value="MD/DNB" {{ old('degree', $doctorData->degree) == 'MD/DNB' ? 'selected' : '' }}>
                                MD/DNB
                            </option>
                        </select>
                        @error('degree')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6 select2-primary">
                        <label class="form-label">PG Degree<font color="red"> </font></label>
                        <select name="pg_degree" class="select2 form-select">
                            <option value="">Select PG Degree</option>
                            <option value="MD"
                                {{ old('pg_degree', $doctorData->pg_degree) == 'MD' ? 'selected' : '' }}>MD</option>
                            <option value="MS"
                                {{ old('pg_degree', $doctorData->pg_degree) == 'MS' ? 'selected' : '' }}>MS</option>
                        </select>
                        @error('pg_degree')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6 select2-primary">
                        <label class="form-label">Diplomate<font color="red"> </font></label>
                        <select name="diplomate" class="select2 form-select">
                            <option value="">Select Diplomate</option>
                            <option value="DNB"
                                {{ old('diplomate', $doctorData->diplomate) == 'DNB' ? 'selected' : '' }}>DNB</option>
                        </select>
                        @error('diplomate')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Name In Bank<font color="red"> </font></label>
                        <input type="text" name="name_in_bank"
                            value="{{ old('name_in_bank', $doctorData->name_in_bank) }}" class="form-control" />
                        @error('name_in_bank')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Bank Name<font color="red"> </font></label>
                        <input type="text" name="bank_name" value="{{ old('bank_name', $doctorData->bank_name) }}"
                            class="form-control" />
                        @error('bank_name')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Account No<font color="red"> </font></label>
                        <input type="text" name="account_no" value="{{ old('account_no', $doctorData->account_no) }}"
                            class="form-control" />
                        @error('account_no')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pincode<font color="red"> </font></label>
                        <input type="number" name="pincode" value="{{ old('pincode', $doctorData->pincode) }}"
                            class="form-control" />
                        @error('pincode')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Branch<font color="red"> </font></label>
                        <input type="text" name="branch" value="{{ old('branch', $doctorData->branch) }}"
                            class="form-control" />
                        @error('branch')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">IFSC<font color="red"> </font></label>
                        <input type="text" name="ifsc_code" value="{{ old('ifsc_code', $doctorData->ifsc_code) }}"
                            class="form-control" />
                        @error('ifsc_code')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-check-label">Gender</label>
                        <div class="col mt-2">
                            <div class="form-check form-check-inline">
                                <input name="gender" class="form-check-input" type="radio" value="Male"
                                    {{ old('gender', $doctorData->gender) == 'Male' ? 'checked' : '' }} />
                                <label class="form-check-label">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input name="gender" class="form-check-input" type="radio" value="Female"
                                    {{ old('gender', $doctorData->gender) == 'Female' ? 'checked' : '' }} />
                                <label class="form-check-label">Female
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-check-label">Are you registered under GST.</label>
                        <div class="col mt-2">
                            <div class="form-check form-check-inline">
                                <input name="gst" class="form-check-input gst" id="gst_no" type="radio"
                                    value="0" {{ old('gst', $doctorData->gst) == '0' ? 'checked' : '' }} checked="" />
                                <label class="form-check-label">No
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input name="gst" class="form-check-input gst" id="gst_yes" type="radio"
                                    value="1" {{ old('gst', $doctorData->gst) == '1' ? 'checked' : '' }} />
                                <label class="form-check-label">Yes</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" id="gst_in_section">
                        <label class="form-check-label">GST IN <font color="red"> *</font></label>
                        <input type="text" name="gst_in" id="gst_in" value="{{ old('gst_in', $doctorData->gst_in) }}"
                            placeholder="GST IN" class="form-control" />
                        @error('gst_in')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6" id="gst_section">
                        <label class="form-label">Upload GST Invoice <font color="red">*
                            <br>Allowed File Types: jpg, jpeg, png, pdf & Max Size: 10 MB
                        </font></label>
                        <input type="file" name="gst_invoice" value="{{ old('gst_invoice') }}"
                            class="form-control" />
                        @if ($doctorData->gst_invoice)
                            <button type="button" class="btn btn-success btn-sm waves-effect waves-light showPopup"
                                style="margin-left: 10px; margin-bottom: 10px;"
                                data-filename="{{ $doctorData->gst_invoice }}" data-title="GST Invoice Copy"
                                data-directory="gst_invoice">
                                View
                            </button>
                        @endif
                        @error('gst_invoice')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Upload Cancelled Cheque <font color="red">
                            <br>Allowed File Types: jpg, jpeg, png, pdf & Max Size: 10 MB
                        </font></label>
                        <input type="file" name="cancelled_cheque" value="{{ old('cancelled_cheque') }}"
                            class="form-control" />
                        @if ($doctorData->cancelled_cheque)
                            <button type="button" class="btn btn-success btn-sm waves-effect waves-light showPopup"
                                style="margin-left: 10px; margin-bottom: 10px;"
                                data-filename="{{ $doctorData->cancelled_cheque }}" data-title="Cancelled Cheque"
                                data-directory="cancelled_cheque">
                                View
                            </button>
                        @endif
                        @error('cancelled_cheque')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Upload Visting Card <font color="red">
                            <br>Allowed File Types: jpg, jpeg, png, pdf & Max Size: 10 MB
                        </font></label>
                        <input type="file" name="visiting_card" value="{{ old('visiting_card') }}"
                            class="form-control" />
                        @if ($doctorData->visiting_card)
                            <button type="button" class="btn btn-success btn-sm waves-effect waves-light showPopup"
                                style="margin-left: 10px; margin-bottom: 10px;"
                                data-filename="{{ $doctorData->visiting_card }}" data-title="Visting Card"
                                data-directory="visiting_card">
                                View
                            </button>
                        @endif
                        @error('visiting_card')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Upload PAN Copy <font color="red">
                            <br>Allowed File Types: jpg, jpeg, png, pdf & Max Size: 10 MB
                        </font></label>
                        <input type="file" name="pan_copy" value="{{ old('pan_copy') }}" class="form-control" />
                        @if ($doctorData->pan_copy)
                        <button type="button"
                            class="btn btn-success btn-sm waves-effect waves-light showPopup"
                            style="margin-left: 10px; margin-bottom: 10px;"
                            data-filename="{{ $doctorData->pan_copy }}"
                            data-title="PAN Copy" data-directory="pan_copy">
                            View
                        </button>
                        @endif
                        @error('pan_copy')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Upload Optional Document <font color="red">
                            <br>Allowed File Types: jpg, jpeg, png, pdf & Max Size: 10 MB
                        </font></label>
                        <input type="file" name="optional_doc" value="{{ old('optional_doc') }}"
                            class="form-control" />
                        @if ($doctorData->optional_doc)
                            <button type="button" class="btn btn-success btn-sm waves-effect waves-light showPopup"
                                style="margin-left: 10px; margin-bottom: 10px;"
                                data-filename="{{ $doctorData->optional_doc }}" data-title="Optional Document"
                                data-directory="optional_doc">
                                View
                            </button>
                        @endif
                        @error('optional_doc')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                </div>
                <div class="pt-6">
                    <button type="submit" class="btn btn-primary me-4">Submit</button>
                    <a href="{{ route('doctorList') }}" class="btn btn-label-secondary"> Cancel </a>
                </div>
            </form>
        </div>

    </div>
<!-- Modal terms -->
    <div class="modal fade" id="view-popup-modal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered1 modal-simple">
          <div class="modal-content">
            <div class="modal-body">
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              <div class="text-center mb-6">
                <h4 class="mb-2" id="popup_title"></h4>
              </div>
              <div class="col-12 text-center mb-6">
                <img src="" id="popup_img" width="400px;" alt="image">
              </div>
              <div class="col-12 text-center">
                <button type="reset" class="btn btn-primary me-3 btn-reset" data-bs-dismiss="modal"
                  aria-label="Close"> Close </button>
              </div>
            </div>
            </div>
        </div>
    </div>
@endsection

@section('custom_js')
    <script type="text/javascript">
        $(document).ready(function() {

        $("button.showPopup").on("click", function() {
                let filename = $(this).data("filename");
                let directory = $(this).data("directory");
                const allowed_extns = ["pdf", "PDF"];
                let ext = filename.split('.').pop();

                if (allowed_extns.includes(ext)) {
                    window.open("{{ url('admin/showPopupFiless') }}/" + directory +"/" + filename, "_blank");
                } else {
                    let title = $(this).data("title");
                    let file_path = "{{ url('admin/showPopupFiless') }}/" + directory +"/" + filename;
                    $("h4#popup_title").text(title);
                    $("img#popup_img").attr("src", file_path);
                    $('div#view-popup-modal').modal('show');
                }
            });

            $(".gst").on("change", function() {
                var gstValue = $(this).val();
                gst(gstValue);
            });

            // Load values
            var gstVal = $('.gst:checked').val();
            gst(gstVal);

            if ($('#gst_yes').is(":checked"))
            {
                $('#gst_in').show();
            }

            // Combine the display logic
            function gst(gstYesNo) {
                if (gstYesNo == '1') {
                    $("#gst_in_section").show();
                    $("#gst_section").show();
                } else {
                    $("#gst_in_section").hide();
                    $("#gst_section").hide();
                    $('#gst_in').val("");
                    $('#gst_invoice').val("");
                }
            }

            $("select#profession").on("change", function() {
                var profession_id = $(this).val();

                if (profession_id) {
                    $.ajax({
                        async: false,
                        url: "{{ url('/admin/specialties') }}/" + profession_id
                    }).done(function(specialties) {

                        $("select#specialty").html(specialties);
                    });
                } else {
                    $('#specialty').val('');
                    $('#specialty').find('option:not(:first)').remove();
                }

            });

            $(".gst").on("click", function() {
                if ($(this).val() == 1) {
                    $('#gst_in').show();
                } else {

                    $('#gst_in').hide();
                    $('#gst_in').val("");
                }
            });



            $("select#state").on("change", function() {
                var state_id = $(this).val();

                if (state_id) {

                    $.ajax({
                        async: false,
                        url: "{{ url('/admin/cities') }}/" + state_id
                    }).done(function(cities) {
                        $("select#city").html(cities);
                    });
                } else {
                    $('#city').val('');
                    $('#city').find('option:not(:first)').remove();
                }
            });



            // $("select#state_id").trigger("change");

            // $('select#city_id').val("{{ old('city_id') }}");


            $("select#profession").trigger("change");

            $('select#specialty').val("{{ old('specialty') ? old('specialty') : $doctorData->specialty ?? '' }}");


            $("select#state").trigger("change");

            $('select#city').val("{{ old('city') ? old('city') : $doctorData->city ?? '' }}");

        });
    </script>
@endsection
