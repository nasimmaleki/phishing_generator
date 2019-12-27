<!DOCTYPE html>
<html>
    <head>
        <title>Survey</title>

        <link href="https://fonts.googleapis.com/css?family=Lato:100" rel="stylesheet" type="text/css">

        <style>
            html, body {
                height: 100%;
            }

            body {
                margin: 0;
                padding: 0;
                width: 100%;
                display: table;
                font-weight: 100;
                font-family: 'Lato';
            }

            .container {
                text-align: center;
                display: table-cell;
                vertical-align: middle;
            }

            .content {
                text-align: center;
                display: inline-block;
            }

            .title {
                font-size: 96px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="content">
                <div class="title">Survey!!!</div>
                <div>Please fill out the Survey honestly to help us in our research.Your answers will not be disclosed.<br/>
                    <b>Shh!!!!Notice:Keep this attack SECRET from people around you!!!this attack has been run by CIC.For more info send email to nmaleki@unb.ca</b>
                <div style="margin: 20px;text-align: left">
                    <form  method="POST" action="{{$route}}" enctype="multipart/form-data">

                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <div class="box-body">

                            @include('forms.controls.text', ['id' => 'email', 'label' => 'Email', 'defaultValue' => null])
                            @include('forms.controls.option', ['id' => 'recognition','values'=>array('yes'=>'yes','No'=>'No') ,'label' => 'Could you detect it was a Phishing Email before downloading/opening attachment?' , 'defaultValue' => 'yes'])
                            @include('forms.controls.option', ['id' => 'attachment','values'=>array('yes'=>'yes','No'=>'No') ,'label' => 'Did you open/ download attachment?' , 'defaultValue' => 'yes'])
                            @include('forms.controls.option', ['id' => 'content','values'=>array('yes'=>'yes','No'=>'No') ,'label' => 'Was the content of the email meaningful to you ?' , 'defaultValue' => 'yes'])
                            @include('forms.controls.option', ['id' => 'hints','values'=>array('nothing'=>'nothing','content/subject'=>'content/subject','sender name'=>'sender name','sender email address'=>'sender email address', 'url'=>'url'),'label' => 'If you could detect it what made you detect this is a phishing email?' , 'defaultValue' => 'nothing'])
                            @include('forms.controls.option', ['id' => 'lures','values'=>array('nothing'=>'nothing','content/subject'=>'content/subject','sender name'=>'sender name','sender email address'=>'sender email address','url' => 'url'),'label' => 'What parts of email was deceptive to you more and made you open/ download attachment?' , 'defaultValue' => 'nothing'])
                            @include('forms.controls.textarea', ['id' => 'explanation','label' => 'More explanation ... ' , 'defaultValue' => ''])
                        </div>

                        <div class="box-footer">
                            <input type="submit" class="btn btn-primary" value="Save">
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
