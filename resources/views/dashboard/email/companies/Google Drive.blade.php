<!DOCTYPE html>

<head>
    <style>

    </style>
</head>
<body>
<div class="logo">
    <p>
        <img style="height: 128px; width: 128px;" src="https://s3.amazonaws.com/knowbe4-images/GOOGLE-DRIVE-VECTORLOGO-DOT-BIZ-128x128.png" alt="Google Drive Logo"><br>
        <span style="background-color: #ffffff;" >Google Drive. Keep everything. Share anything.</span></p>
</div>
<p style="font-weight: bold" class="subject">{{$subject}}</p>
<div class="greeting">{{$greeting}}</div>
<div class="main">
    <div class="problem">
        {{$problem}}
    </div>
    <div class="solution">
        {{$solution}}
    </div>
    <div>
        <a class="link" href="{{$href}}">{{$link}}</a>
    </div>
</div>
<div class="signature">{{$signature}}</div>
<br/>
<hr>
@include('dashboard.email.image')
<p style="font-size: smaller">@ Copyright 2016 Google Enterprises. All Rights Reserved</p><p>&nbsp;</p><p>--footer--</p>
</body>