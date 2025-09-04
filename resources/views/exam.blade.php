@extends('layouts.app')
@section('custom_css')
    <style>
        .questionnaire p {
            margin-left: 35px !important;
            margin-top: -27px !important;
        }
    </style>
@endsection

@section('content')
    <?php
    $questions_data = json_decode($questions->questions, true);
    $answers = [];
    $page_no = -1;
    $total_qts = count($questions_data);

    // dd($total_qts);

    ?>
    <section class="section pt-3 pb-6 bg-body">
        <div class="container mt-6">
            <div class="row">
                <div class="col-12">
                    <form action="{{ url('submitPaper') }}" method="POST" class="questionnaire" id="questionnaire">
                        {{ csrf_field() }}
                        <input type="hidden" name="userId" value="{{ $userId }}" />
                        <input type="hidden" name="guid" value="{{ $guid }}" />
                        <?php
                        $i = 0;
                        $a = 1;
                        $radioinc = 0;
                        $qtno = 0;
                        $pageClass = $pageCnt = 0;
                        ?>
                        <div class="span8" style="text-align:right; margin-top:60px">
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12 ">
                                        @foreach ($questions_data as $indx => $question)
                                            <span id="qstblocks">
                                                <ol style="list-style: none;">
                                                    <li class="pg{{ $pageClass }}">

                                                        <?php
                                                        echo '<h5 class="my-6">' . strip_tags($a++ . '.&nbsp;&nbsp;' . $question['question']) . '</h5>';
                                                        ?>

                                                        <input type="hidden" name="qts[<?php echo $i; ?>][qt]"
                                                            value="<?php echo $i; ?>">
                                                        <ul style="list-style: none;">
                                                            @if (array_key_exists('type', $question))
                                                                <?php
                                                                $z = 0;
                                                                $checked = false;

                                                                echo '<li style="margin: 20px 0px;">' . '<input type="text" style="width:90%; border-style: ridge; text-align: left;" class="form-control opt' . $qtno . ' txt " name="qts[' . $i . '][answer]" id="radio' . $radioinc . '" id="test1" placeholder="Type your answer here">';

                                                                $z++;
                                                                $radioinc++;

                                                                $qtno++;
                                                                ?>
                                                            @else
                                                                <?php
                                                                $z = 0;
                                                                $checked = false;
                                                                for ($j = 0; $j < count($question['options']); $j++) {
                                                                    $lindx = array_search($indx, array_column($answers, 'qt'));
                                                                    if ($lindx !== false && $answers[$lindx]['answer'] == $j) {
                                                                        $checked = 'checked';
                                                                        $page_no = $answers[$lindx]['qt'];
                                                                    } else {
                                                                        $checked = false;
                                                                    }
                                                                    // echo '<li style="margin: 20px 0px;">' . '<input type="radio" class="form-check-input opt' . $qtno . ' option" name="qts[' . $i . '][answer]" id="radio' . $radioinc . '" id="test1" name="radio-group"  value="' . $j . '" ' . $checked . '>&nbsp;&nbsp;<label id="options" class="form-check-label gap-1" for="radio' . $radioinc . '" >' . $question['options'][$j] . '</label></li>';
                                                                    echo '
                                                                                                                                                                                                        <div class="row gy-6">
                                                                                                                                                                                                            <div class="col-md-12">
                                                                                                                                                                                                                <div class="form-check custom-option custom-option-icon ' .
                                                                        $checked .
                                                                        '">
                                                                                                                                                                                                                    <label id="options" class="d-flex p-2 form-check-label custom-option-content" for="radio' .
                                                                        $radioinc .
                                                                        '">
                                                                                                                                                                                                                        <input type="radio"
                                                                                                                                                                                                                            name="qts[' .
                                                                        $i .
                                                                        '][answer]"
                                                                                                                                                                                                                            class="form-check-input opt' .
                                                                        $qtno .
                                                                        ' option"
                                                                                                                                                                                                                            id="radio' .
                                                                        $radioinc .
                                                                        '"
                                                                                                                                                                                                                            value="' .
                                                                        $j .
                                                                        '" ' .
                                                                        $checked .
                                                                        ' />&nbsp;&nbsp;&nbsp;' .
                                                                        $question['options'][$j] .
                                                                        '
                                                                                                                                                                                                                    </label>
                                                                                                                                                                                                                </div>
                                                                                                                                                                                                            </div>
                                                                                                                                                                                                        </div>';
                                                                    $z++;

                                                                    $radioinc++;
                                                                }
                                                                $qtno++;
                                                                ?>
                                                            @endif


                                                        </ul>
                                                    </li>
                                                </ol>
                                            </span>
                                            <?php $i++; ?>
                                        @endforeach

                                        <ul style="list-style:none;">
                                            <li class="submit_btn text-center">
                                                {{-- <input type="submit" name="sbtcomplete" id="sbtcomplete"
                                                    class="btn btn-success sbtcomplete exam_btn" value="Save & Submit"> --}}
                                                <button type="submit" name="sbtcomplete" id="sbtcomplete"
                                                    class="btn btn-success sbtcomplete exam_btn" value="Save & Submit">Save & Submit</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('custom_js')
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> --}}

    <script type="text/javascript">
        $(document).ready(function() {
            let total_qts = {{ $total_qts }};

            $(".sbtcomplete").on("click", function(e) {
                e.preventDefault();

                let all_answered = 0;

                $("li[class^='pg']").each(function() {
                    let questionAnswered = false;

                    // Check for checkboxes
                    if ($(this).find('input[type="checkbox"]').length > 0) {
                        if ($(this).find('input.option:checked').length > 0) {
                            questionAnswered = true;
                        }
                    }
                    // Check for text inputs
                    else if ($(this).find('input[type="text"]').length > 0) {
                        if ($(this).find('input[type="text"]').val().trim() !== "") {
                            questionAnswered = true;
                        }
                    }
                    // Check for radio inputs
                    else if ($(this).find('input[type="radio"]').length > 0) {
                        if ($(this).find('input:checked').length > 0) {
                            questionAnswered = true;
                        }
                    }


                    if (questionAnswered) {
                        all_answered++;
                        $(this).parent().css('border', 'none'); // Remove border if answered
                    } else {
                        $(this).parent().css('border',
                        '1px solid red'); // Add border if not answered
                    }
                });


                if (total_qts == all_answered) {
                    $("form#questionnaire").submit();
                }
            });
        });
    </script>
@endsection
