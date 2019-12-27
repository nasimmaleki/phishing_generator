<div>
    <div style="padding: 14px; margin-bottom: 4px; background-color: #008eb9; -moz-border-radius: 5px; -webkit-border-radius: 5px; border-radius: 5px;">
        <img style="display: block; border: 0px; width: 50px; height: 50px;" src="http://www.gamingcypher.com/wp-content/uploads/2013/11/twitter-logo-small.jpg" alt="Twitter">
    </div>
    <div style="font-weight:bold" class="subject">{{$subject}}</div>
    <div class="greeting">{{$greeting}}</div>
    <div class="main">
        <div class="problem">
            {{$problem}}
        </div>
        <div class="solution">
            {{$solution}}
        </div>
    </div>
    <a class="link" href="{{$href}}" target="_blank" rel="noopener" style="border-radius: 3px;font-size: 15px;color: white;/* border: 1px #1373b5 solid; */text-decoration: none;padding: 14px 7px 14px 7px;width: 150px;max-width: 150px;font-family: proxima_nova,'Open Sans','lucida grande','Segoe UI',arial,verdana,'lucida sans unicode',tahoma,sans-serif;margin: 6px auto;display: block;background-color: #007ee6;text-align: center;">{{$link}}</a>
    <br/>
    <div>
        <div class="signature" >{{$signature}}</div>
    </div>
    <p style="font-family: 'Helvetica Neue', Arial, Helvetica, sans-serif; margin-top: 5px; font-size: 10px; color: #888888;">If you received this message in error and did not sign up for a Twitter account, click <a href="{{$href}}">not my account</a>.<br><br><br><br>--footer</p>
    @include('dashboard.email.image')
</div>