@extends ('dashboard.template')
@section('libraries')

    <script src="/libs/autocomflete/jquery.autocomflete.js"></script>

@stop

@section('CSS')

    <link rel="stylesheet" href="/libs/autocomflete/jquery.autocomflete.css">

@stop
@section('content')

    <div class="row">
        <div class="col-xs-12">

            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">New content</h3>
                </div><!-- /.box-header -->

                <form  method="POST" action="{{$route}}" enctype="multipart/form-data">

                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="id" id="id" value="new">
                    <input type="hidden" name="greeting"  id="Tgreeting"  value="">
                    <input type="hidden" name="problem" id="Tproblem" value="">
                    <input type="hidden" name="solution" id="Tsolution" value="">
                    <input type="hidden" name="apology" id="Tapology" value="">
                    <input type="hidden" name="linkindicator" id="Tlink" value="">
                    <input type="hidden" name="note" id="Tnote" value="">
                    <input type="hidden" name="signature" id="Tsignature" value="">
                    <div class="box-body">

                        @yield('controls')

                    </div>

                    <div class="box-footer">
                        <input type="submit" id="add" class="btn btn-primary" value="Add">
                    </div>

                </form>
                <div id="generatedmail" style="display: none">

                </div>

            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script type="text/javascript">
        // Using jQuery.
        $('#add').on('click',function () {
            var html=CKEDITOR.instances.mainmessage.getSnapshot();
            var dom=document.getElementById("generatedmail");
            dom.innerHTML=html;

            // $("#subject").val($("#subjectt").val());
            $("#greeting").val($(".greeting").text());
            $("#problem").val($(".problem").text());
            $("#solution").val($(".solution").text());
            $("#signature").val($(".signature").text());
            $("#link").val($(".link").text());
            $("#note").val($(".note").text());
            $("#apology").val($(".apology").text());
        });

        $(function() {
            $('form').each(function() {
                $(this).find('input').keypress(function(e) {
                    // Enter pressed?
                    if(e.which == 10 || e.which == 13) {
                        this.form.submit();
                    }
                });

//                $(this).find('input[type=submit]').hide();
            });
        });
    </script>
@stop

@section('footer')

@stop
