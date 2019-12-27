@extends ('dashboard.template')
@section('libraries')

    <script src="/libs/autocomflete/jquery.autocomflete.js"></script>
    <script src="/libs/jquery.form-gallery.js"></script>

@stop

@section('CSS')

    <link rel="stylesheet" href="/libs/autocomflete/jquery.autocomflete.css">

@stop
@section('content')
    <ul class="nav nav-tabs">
        @yield('tabs')
    </ul>

    <div class="row">
        <div class="col-xs-12">


            <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">New content</h3>
                </div><!-- /.box-header -->

                <form  method="POST" action="{{ route("$routeName.store") }}" enctype="multipart/form-data">

                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                    <div class="box-body">              

                        @yield('controls')            

                    </div>

                    <div class="box-footer">
                        <input type="submit" class="btn btn-primary" value="Save">
                    </div>

                </form>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        // Using jQuery.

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
