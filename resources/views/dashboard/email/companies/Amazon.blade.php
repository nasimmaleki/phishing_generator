   <div class="logo">
        <img src="https://images-na.ssl-images-amazon.com/images/G/01/x-locale/common/logo-and-your-done._V192240507_.gif" alt="Amazon.com Logo" width="155" height="42" border="0">
    </div>
    <div class="subject" style="font-weight: bold"><p>{{$subject}}</p></div>
    <div class="greeting">{{$greeting}}</div>
    <div class="main">
        <div class="problem">
            {{$problem}}
        </div>
        <div class="solution">
            {{$solution}}
        </div>
        <div class="link">
            {{$link}}
        </div>
        <a href="{{$href}}">link</a>
    </div>
    <div class="signature">{{$signature}}</div>
   <br/>
   <hr>
   @include('dashboard.email.image')
    <div  align="left" style="font-family: Verdana, Arial, Helvetica, sans-serif ;font-size: smaller"> If you are reading
            this, you probably already know that this is a phishing test! It was sent by --customer-- - <a>click here</a> (or copy/paste the URL) to report that you successfully detected it.<br><br> As per CAN-SPAM 2003 (US), Opt-In Directive 2002/58/EC (EU) and CASL (Canada), this is not a marketing message. This message is a specific test sent
            by --customer-- to --learner_first--  --learner_last-- through the Phish.io security awareness
            web site. For more information, please see <a href="http://www.phish.io" target="_blank" data-saferedirecturl="https://www.google.com/url?hl=en&amp;q=http://www.phish.io&amp;source=gmail&amp;ust=1525465048529000&amp;usg=AFQjCNHCrkIfS2qTkGxgITaoGUW7M6weMQ">Phish.io</a>.<br><br><a>Unsubscribe</a> - <a>Report Spam</a> - <a>Report Phishing</a>
    </div>
