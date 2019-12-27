<div>
    <img data-cke-saved-src="https://s3.amazonaws.com/securityiq/phishing-templates/logos/logo-dropbox.png" src="https://s3.amazonaws.com/securityiq/phishing-templates/logos/logo-dropbox.png" alt="" style="margin:30px 0 15px 0; width:150px">
    <br/>
    <div style="font-weight:bold" class="subject">{{$subject}}</div>
    <div class="greeting">{{$greeting}}</div>
    <div class="main">
        <div>
            <div class="problem">{{$problem}}</div>
        </div>
        <div>
            <div class="solution" >{{$solution}}</div>
        </div>
    </div>
    <a class="link" href="{{$href}}" target="_blank" rel="noopener" style="border-radius: 3px;font-size: 15px;color: white;/* border: 1px #1373b5 solid; */text-decoration: none;padding: 14px 7px 14px 7px;width: 150px;max-width: 150px;font-family: proxima_nova,'Open Sans','lucida grande','Segoe UI',arial,verdana,'lucida sans unicode',tahoma,sans-serif;margin: 6px auto;display: block;background-color: #007ee6;text-align: center;">{{$link}}</a>
    <br/>
    <div>
        <div class="signature" >{{$signature}}</div>
    </div>
    @include('dashboard.email.image')
</div>
