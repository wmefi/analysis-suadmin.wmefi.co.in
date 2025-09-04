@extends('layouts.app')

@section('content')
    <section class="section-py bg-body" style="min-height:calc(100vh - 60px);">
        <div class="container mt-12">
            <h4 class="text-center mb-5">
                <span class="position-relative fw-extrabold z-1">Profile Details</span>
            </h4>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                                <!-- 1. Delivery Address -->
                                <form method="POST" action="{{ url('updateProfile/' . $profileData->token) }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="row g-6">

                                            <div class="col-md-6">
                                                <label class="form-label" for="name">Name of the doctor (as per PAN) <font color="red">*</font></label>
                                                    <input type="text" name="name" id="name"
                                                        class="form-control required fl-input"
                                                        value="{{ old('name', $profileData->name) }}" placeholder="Enter Name" />
                                                    @error('name')
                                                        <span class="messages">
                                                            <p class="text-danger error">{{ $message }}</p>
                                                        </span>
                                                    @enderror
                                            </div>


                                            <div class="col-md-6">
                                                <label class="form-label" for="mobile">Mobile No. </label>
                                                <h6> {{$profileData->mobile}}</h6>
                                                {{-- <input type="text" name="mobile" id="mobile"
                                                    class="form-control required phone-mask"
                                                    value="{{ old('mobile', $profileData->mobile) }}"
                                                    placeholder="Enter Mobile" readonly />
                                                @error('mobile')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                @enderror --}}
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label" for="email">Email <font color="red">*</font></label>
                                                <input type="text" name="email" id="email"
                                                    class="form-control required"
                                                    value="{{ old('email', $profileData->email) }}"
                                                    placeholder="Enter Email" />
                                                @error('email')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label" for="pan_no">PAN No. <font color="red">*</font></label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" name="pan_no" id="pan_no"
                                                        class="form-control required fl-input"
                                                        value="{{ old('pan_no', $profileData->pan_no) }}"
                                                        placeholder="Enter PAN No.">
                                                </div>
                                                @error('pan_no')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <div class="row g-6">
                                                    <div>
                                                        <label class="form-check-label" for="gender">Gender <font color="red">*</font></label><br/>
                                                        <div class="form-check form-check-inline mt-3">
                                                            <input name="gender" class="form-check-input required" id="Male"
                                                                type="radio" value="Male"
                                                                {{ old('gender', $profileData->gender) == 'Male' ? 'checked' : '' }} />
                                                            <label class="form-check-label d-flex gap-1" for="Male">
                                                                Male
                                                            </label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input name="gender" class="form-check-input required" id="Female"
                                                                type="radio" value="Female"
                                                                {{ old('gender', $profileData->gender) == 'Female' ? 'checked' : '' }} />
                                                            <label class="form-check-label d-flex gap-1" for="Female">
                                                                Female
                                                            </label>
                                                        </div>
                                                        @error('gender')
                                                            <span class="messages">
                                                                <p class="text-danger error">{{ $message }}</p>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <div class="col-md-3">
                                                <label class="form-label" for="state">State <font color="red">*</font></label>
                                                <select name="state" id="state" class="form-select">
                                                    <option value="">-- Select State --</option>
                                                    @foreach ($states as $row)
                                                        <option value="{{ $row->state_id }}"
                                                            {{ old('state', $profileData->state) == $row->state_name ? 'selected' : '' }}>
                                                            {{ $row->state_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('state')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label" for="city">City <font color="red">*</font></label>
                                                <select name="city" id="city" class="form-select">
                                                    <option value="">-- Select City --</option>
                                                </select>
                                                @error('city')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label">Pincode <font color="red">*</font></label>
                                                <input type="number" name="pincode" value="{{ old('pincode', $profileData->pincode) }}" class="form-control" />
                                                @error('pincode')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label" for="mci_no">MCI Registration No <font color="red">*</font></label>
                                                <input type="text" name="mci_no" id="mci_no"
                                                    class="form-control required"
                                                    value="{{ old('mci_no', $profileData->mci_no) }}"
                                                    placeholder="Enter MCI No">
                                                @error('mci_no')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                @enderror
                                            </div>

                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="row g-6">

                                            <div class="col-md-6">
                                                <label class="form-label" for="pan_copy">Upload PAN Copy
                                                    <font color="red">*
                                                        <br>Allowed File Types: jpg, jpeg, png, pdf & Max Size: 10 MB
                                                    </font></label>
                                                @if ($profileData->pan_copy)
                                                    <button type="button"
                                                        class="btn btn-success btn-sm waves-effect waves-light showPopup"
                                                        style="margin-left: 10px; margin-bottom: 10px;"
                                                        data-filename="{{ $profileData->pan_copy }}"
                                                        data-title="PAN Copy" data-directory="pan_copy">
                                                        View
                                                    </button>
                                                @endif
                                                <input type="file" name="pan_copy" id="pan_copy"
                                                    class="form-control required fl-input" />
                                                @error('pan_copy')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label" for="city">Cancelled Cheque
                                                    <font color="red">*
                                                        <br>Allowed File Types: jpg, jpeg, png, pdf & Max Size: 10 MB
                                                    </font></label>
                                                @if ($profileData->cancelled_cheque)
                                                    <button type="button"
                                                        class="btn btn-success btn-sm waves-effect waves-light showPopup"
                                                        style="margin-left: 10px; margin-bottom: 10px;"
                                                        data-filename="{{ $profileData->cancelled_cheque }}"
                                                        data-title="Cancelled Cheque" data-directory="cancelled_cheque">
                                                        View
                                                    </button>
                                                @endif
                                                <input type="file" name="cancelled_cheque" id="cancelled_cheque"
                                                    class="form-control required fl-input" />
                                                @error('cancelled_cheque')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                @enderror
                                            </div>

                                        </div>
                                    </div>
                                    <hr />

                                    <div id="bottom-wizard" class="text-center">
                                        {{-- <button type="submit" class="btn btn-primary">Submit</button> --}}


                                        @if($profileData->registration_complete != 1 || $profileData->registration_complete == null)
                                            <button type="submit" id="submit" name="save_and_review_later" value="save_and_review_later" class="btn btn-primary">Save & Proceed to Survey</button>
                                            <button type="button" name="backward" class="backward btn btn-outline-primary"
                                            onclick="window.location.href = '{{ url('/landingPage') }}'">Cancel</button>
                                        @else
                                            <a href="{{url('/landingPage')}}"><button type="button" class="backward btn btn-outline-primary">Back</button>  </a>
                                        @endif
                                    </div>

                                </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
@section('custom_css')
    <style>
        .modal-open[style] {
            padding-right: 0px !important;
        }
    </style>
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
                    window.open("{{ url('/showPopupFiles') }}/" + directory +"/" + filename, "_blank");
                } else {
                    let title = $(this).data("title");
                    let file_path = "{{ url('/showPopupFiles') }}/" + directory +"/" + filename;

                    $("h4#popup_title").text(title);
                    $("img#popup_img").attr("src", file_path);
                    $('div#view-popup-modal').modal('show');
                }
            });

            //State City DDL Related Code
            $("select#state").on("change", function() {
                var state_id = $(this).val();
                if (state_id) {
                    $.ajax({
                        async: false,
                        url: "{{ url('/cities') }}/" + state_id
                    }).done(function(cities) {
                        $("select#city").html(cities);
                    });
                }
                else
                {
                    $('#city').val('');
                    $('#city').find('option:not(:first)').remove();
                }
            });

            $('#state').val("{{ old('state') ? old('state') : $profileData->state ?? '' }}").trigger("change");
            $('#city').val("{{ old('city') ? old('city') : $profileData->city ?? '' }}");

            //Profession and Specialty DDL Related Code
            $("select#profession").on("change", function() {
                var profession_id = $(this).val();

                if (profession_id) {
                    $.ajax({
                    async: false,
                    url: "{{ url('/specialties') }}/" + profession_id
                }).done(function(specialties) {
                    $("select#specialty").html(specialties);
                });
                }
                else
                {
                    $('#specialty').val('');
                    $('#specialty').find('option:not(:first)').remove();
                }

            });

            $('#profession').val("{{ old('profession') ? old('profession') : $profileData->profession ?? '' }}").trigger("change");
            $('#specialty').val("{{ old('specialty') ? old('specialty') : $profileData->specialty ?? '' }}");

            $('#gst_section').hide();

            if($('#gst_yes').is(":checked"))
            {
                $('#gst_section').show();
            }

            $(".gst").on("click", function () {
                if($(this).val() == 1)
                {
                    $('#gst_section').show();
                }
                else{
                    $('#error_gst_in').remove();
                    $('#gst_in').val("");
                    $('#gst_invoice').val("");
                    $('#gst_section').hide();
                }
            });
        });
    </script>
@endsection
