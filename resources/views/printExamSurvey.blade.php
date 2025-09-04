<!doctype html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light-style layout-navbar-fixed layout-wide"
    dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="front-pages-no-customizer"
    data-style="light">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ config('settings.APP_NAME') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Free HTML5 Website Template by freshdesignweb.com" />
    <meta name="keywords" content="free website templates, free html5, free template, free bootstrap, free website template, html5, css3, mobile first, responsive" />
    <meta name="author" content="freshdesignweb.com" />
    {{-- <link href="{{asset('frontend/css/onlineexam.css')}}" rel="stylesheet" /> --}}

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
            width:200px;
        }
        *{ font-family: DejaVu Serif !important;}
    </style>

</head>

<body>

    <nav class="" role="navigation">
        <div id="" style="align-self: center;">
            <img src="{{ asset('frontend/assets/img/logo.png') }}">
        </div>
    </nav>

    <div id="page" style="margin: 0px 0px;">
        <?php
            $questions_data = json_decode($questions->questions, true);
            $answers = [];
            $page_no = -1;
        ?>
            <?php
                $i = 0; $a = 1; $radioinc = 0; $answers = 0; $count = 0;
            ?>
            <h2>
                <center>{{ $questions->survey_name }}</center>
            </h2>
            <br>
            @foreach ($questions_data as $indx => $question)
                <span id="qstblocks">
                    <ol style="margin: 5px 0px;list-style: none;">
                        <li>
                            <?php
                            echo $a++;
                            echo ")\t";
                            echo strip_tags($question['question']);

                            ?></b>
                            <input type="hidden" name="qts[<?php echo $i; ?>][qt]" value="<?php echo $i; ?>">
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
                                            echo '<li style="margin: 15px 0px;"><input type="radio"  disabled name="qts[' .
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

                                        echo '<li style="margin: 15px 0px;">' .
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
    </div>
</body>
</html>
