@extends('layouts.app')

@section('content')
    <?php
    $questions_data = json_decode($questions->questions, true);
    $answers = [];
    $page_no = -1;
    //if ($d_answers->answers) {
    //    $answers = json_decode($d_answers->answers, true);
    //}
    ?>
    <link href="{{ asset('frontend/assets/css/onlineexam.css') }}" rel="stylesheet" />

    <style>
        .questionnaire p {
            margin-left: 60px !important;
            margin-top: -20px !important;
            margin-bottom: 30px;
        }

        table.qustbl tr {
            display: block !important;
        }

        table.qustbl td {
            width: 200px;
        }
    </style>
    <div class="col-sm-12" style="margin-top:60px"><br>
        <form action="#" method="POST" class="questionnaire">
            {{ csrf_field() }}
            <?php
            $i = 0;
            $a = 1;
            $radioinc = 0;
            $answers = 0;
            $count = 0;
            ?>

            <br>
            <section class="span8 section pt-3 pb-6 bg-body">
                <div class="container mt-6">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h2 class="mb-2" style="text-align: center">
                                        <strong>{{ $questions->survey_name }}</strong>
                                    </h2>

                                    <div class="row">
                                        <div class="col-lg-12 ">
                                            @foreach ($questions_data as $indx => $question)
                                                <span id="qstblocks">
                                                    <ol style="margin: 30px 0px;list-style: none;">
                                                        <li>
                                                            <h5 class="my-6">
                                                                <?php
                                                                echo $a++ . '. ';
                                                                echo html_entity_decode($question['question']);
                                                                ?>
                                                            </h5></b>
                                                            <input type="hidden" name="qts[<?php echo $i; ?>][qt]"
                                                                value="<?php echo $i; ?>">
                                                            <ul style="list-style: none;">
                                                                @if (array_key_exists('type', $question))
                                                                    <?php
                                                                    $z = 0;
                                                                    $checked = false;

                                                                    echo '<label  class="form-check-label gap-1" ><b>Answer:</b> ' . $useranswers[$i]->answer . '</label>';

                                                                    $z++;
                                                                    $radioinc++;
                                                                    $checked = '';

                                                                    $count++;
                                                                    ?>
                                                                @else
                                                                    <?php
                                                                    $z = 0;
                                                                    $checked = false;
                                                                    for ($j = 0; $j < count($question['options']); $j++) {
                                                                        if (!property_exists($useranswers[$count], 'answer')) {
                                                                            echo '<li style="margin: 20px 0px;">' .
                                                                                '<input type="radio"  disabled name="qts[' .
                                                                                $i .
                                                                                '][answer]" id="radio' .
                                                                                $radioinc .
                                                                                '" id="test1" name="radio-group"  value="' .
                                                                                $j .
                                                                                '" ' .
                                                                                $checked .
                                                                                '>
                                                                                <label id="options" for="radio' .
                                                                                $radioinc .
                                                                                '" >' .
                                                                                $question['options'][$j] .
                                                                                '</label></li>';
                                                                            continue;
                                                                        }

                                                                        if ($useranswers[$count]->answer == $j) {
                                                                            $checked = 'checked';
                                                                        }

                                                                        echo '<li style="margin: 20px 0px;">' .
                                                                            '<input type="radio" onclick="return false" name="qts[' .
                                                                            $i .
                                                                            '][answer]" id="radio' .
                                                                            $radioinc .
                                                                            '" id="test1" name="radio-group"  value="' .
                                                                            $j .
                                                                            '" ' .
                                                                            $checked .
                                                                            '>
                                                                            <label id="options" for="radio' .
                                                                            $radioinc .
                                                                            '" >' .
                                                                            $question['options'][$j] .
                                                                            '</label></li>';

                                                                        $z++;
                                                                        $radioinc++;
                                                                        $checked = '';
                                                                    }
                                                                    $count++;
                                                                    ?>
                                                                @endif
                                                                <br>
                                                            </ul>
                                                        </li>
                                                    </ol>
                                                </span>

                                                <?php $i++; ?>
                                            @endforeach

                                            <hr />
                                            <div class="submit_btn text-center">
                                                <a href="{{ url('/printExamSurvey/' . $token) }}" class="btn btn-primary"> Download </a>
                                                <a href="{{ url()->previous() }}" class="btn btn-label-secondary waves-effect"> Cancel </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </form>
    </div>
@endsection
