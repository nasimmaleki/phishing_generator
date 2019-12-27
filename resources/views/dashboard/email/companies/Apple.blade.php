<!DOCTYPE html>

<head>
    <style>

    </style>
</head>
<div class="logo"> <img style="display: inline-block; height: 28px; width: 24px;" src="https://s3.amazonaws.com/securityiq/phishing-templates/apple/logo.png" alt="Apple" data-mce-src="https://s3.amazonaws.com/securityiq/phishing-templates/apple/logo.png" data-mce-style="display: inline-block; height: 28px; width: 24px;"></div>
<p style="font-weight: bold" class="subject">{{$subject}}</p>

<div class="greeting">{{$greeting}}</div>
<div class="main">
    <div class="problem">
        {{$problem}}
    </div>
    <div class="solution">
        {{$solution}}
    </div>
    <div class="link">
        <a href="{{$href}}">{{$link}}</a>
    </div>
</div>
<div class="signature">{{$signature}}</div>
</div>
<br/>
<hr>
@include('dashboard.email.image')
<div style=" text-align: center;" >
    <a role="link" href="{{$href}}" target="_blank" rel="noopener"
       data-mce-href="{{$href}}" data-mce-selected="1">﻿Apple ID</a> |
    <a role="link" href="{{$href}}" target="_blank" rel="noopener">Support</a>
    |<a role="link" href="{{$href}}" target="_blank" rel="noopener" >Privacy Policy</a>
</div>

<div style="padding: 0; margin-bottom: 0; text-align: center; font: 11px/15px Geneva,Verdana,Arial,Helvetica,sans-serif; color: #888;" data-mce-style="padding: 0; margin-bottom: 0; text-align: center; font: 11px/15px Geneva,Verdana,Arial,Helvetica,sans-serif; color: #888;">Apple Inc. One Apple Park Way, Cupertino, CA 95014, United States.</div>
