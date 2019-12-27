<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Phishing Generator Dashboard</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    {{--<link rel="stylesheet" type="text/css" href="/libs/adminLTE/plugins/ckeditor/contents.css">--}}
    {{--<link rel="stylesheet" href="/css/bootstrap.min.css">--}}
    <!-- Font Awesome -->
    <link rel="stylesheet" href="/libs/font_awesome/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="/libs/ionicons/ionicons.min.css">
    <!-- Theme style -->
    <!-- AdminLTE Skins. We have chosen the skin-blue for this starter
          page. However, you can choose any other skin. Make sure you
          apply the skin class to the body tag so the changes take effect.
    -->
    <link rel="stylesheet" href="/libs/adminLTE/dist/css/skins/skin-blue.min.css">
    <link rel="stylesheet" href="/libs/adminLTE/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="/libs/adminLTE/bootstrap/css/bootstrap.min.css">
    <link type="text/css" href="/libs/adminLTE/bootstrap/css/bootstrap-timepicker.min.css" />
    <link rel="stylesheet" href="/libs/adminLTE/plugins/select2/select2.min.css" />
    <link rel="stylesheet" href="/libs/autocomflete/jquery.autocomflete.css">

    @yield('CSS')


            <!-- HTML5 Shim and Respond.js1 IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js1 doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js1"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js1"></script>

    <![endif]-->

    <!-- REQUIRED JS SCRIPTS -->

    <!-- jQuery 2.1.4 -->

    {{--<script src="/libs/adminLTE/plugins/bootstrap-wysihtml5/"></script>--}}

    <script src="/libs/adminLTE/plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- Bootstrap 3.3.5 -->

    <script src="/libs/adminLTE/bootstrap/js/bootstrap.min.js"></script>
    <!-- AdminLTE App -->
    <script src="/libs/adminLTE/dist/js/app.min.js"></script>
    <script type="text/javascript" src="/libs/adminLTE/bootstrap/js/bootstrap-timepicker.min.js"></script>
    <script type="text/javascript" src="/libs/autocomflete/jquery.autocomflete.js"></script>
    <script type="text/javascript" src="/libs/autocomflete/jquery.autocomfletev2.js"></script>
    <script type="text/javascript" src="/libs/autocomflete/jquery.autocomfletev2.js"></script>
    <script type="text/javascript" src="/libs/adminLTE/plugins/select2/select2.full.min.js"></script>



    {{--<script src="/js1/bootstrap-wysihtml5.js1"></script>--}}
    {{--<script src="/libs/adminLTE/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js1"></script>--}}
    {{--<script src="/libs/ckeditor/config.js1"></script>--}}

    @yield('libraries')

</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

    <!-- Main Header -->
    <header class="main-header">

        <!-- Logo -->
        <a href="/admin/dashboard" class="logo">
            <!-- mini logo for sidebar mini 50x50 pixels -->
            <span class="logo-mini"><b>P</b>shing</span>
            <!-- logo for regular state and mobile devices -->
            <span class="logo-lg"><b>Phishing</b></span>
        </a>

        <!-- Header Navbar -->
        <nav class="navbar navbar-static-top" role="navigation">
            <!-- Sidebar toggle button-->
            <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                <span class="sr-only">Toggle navigation</span>
            </a>
            <!-- Navbar Right Menu -->
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <!-- Notifications Menu -->
                    {{--<li class="dropdown notifications-menu" style="display: none;">--}}
                        {{--<!-- Menu toggle button -->--}}
                        {{--<a href="#" class="dropdown-toggle" data-toggle="dropdown">--}}
                            {{--<i class="fa fa-question-circle"></i>--}}
                            {{--<span class="label label-warning">10</span>--}}
                        {{--</a>--}}
                        {{--<ul class="dropdown-menu">--}}
                            {{--<li class="header">You have 10 notifications</li>--}}
                            {{--<li>--}}
                                {{--<!-- Inner Menu: contains the notifications -->--}}
                                {{--<ul class="menu">--}}
                                    {{--<li><!-- start notification -->--}}
                                        {{--<a href="#">--}}
                                            {{--<i class="fa fa-users text-aqua"></i> 5 new newsletter members joined today--}}
                                        {{--</a>--}}
                                    {{--</li><!-- end notification -->--}}
                                {{--</ul>--}}
                            {{--</li>--}}
                            {{--<li class="footer"><a href="#">View all</a></li>--}}
                        {{--</ul>--}}
                    {{--</li>--}}

                    <!-- Site Language Menu -->

                    <!-- User Account Menu -->
                    {{--<li class="dropdown user user-menu">--}}
                        {{--<!-- Menu Toggle Button -->--}}
                        {{--<a href="#" class="dropdown-toggle" data-toggle="dropdown">--}}
                            {{--<!-- The user image in the navbar-->--}}
                            {{--<img src="/libs/adminLTE/dist/img/user2-160x160.jpg" class="user-image" alt="User Image">--}}
                            {{--<!-- hidden-xs hides the username on small devices so only the image appears. -->--}}
                            {{--<span class="hidden-xs">{{ Auth::user()->role }}</span>--}}
                        {{--</a>--}}
                        {{--<ul class="dropdown-menu">--}}
                            {{--<!-- The user image in the menu -->--}}
                            {{--<li class="user-header">--}}
                                {{--<img src="/libs/adminLTE/dist/img/face.png" class="img-circle" alt="User Image">--}}
                                {{--<p>--}}
                                     {{--{{Auth::user()->name}}--}}
                                    {{--<small>--}}

                                    {{--</small>--}}
                                {{--</p>--}}
                            {{--</li>--}}
                            {{--<!-- Menu Body -->--}}
                            {{--<li class="user-body">--}}
                                {{--<div class="col-xs-4 text-center">--}}
                                    {{--<a href="#">Followers</a>--}}
                                {{--</div>--}}
                                {{--<div class="col-xs-4 text-center">--}}
                                    {{--<a href="#">Sales</a>--}}
                                {{--</div>--}}
                                {{--<div class="col-xs-4 text-center">--}}
                                    {{--<a href="#">Friends</a>--}}
                                {{--</div>--}}
                            {{--</li>--}}
                            {{--<!-- Menu Footer-->--}}
                            {{--<li class="user-footer">--}}
                                {{--<div class="pull-right">--}}
                                    {{--<a href="/auth/logout" class="btn btn-default btn-flat">Sign out</a>--}}
                                {{--</div>--}}
                            {{--</li>--}}
                        {{--</ul>--}}
                    {{--</li>--}}

                </ul>
            </div>
        </nav>
    </header>
    <!-- Left side column. contains the logo and sidebar -->
    <aside class="main-sidebar">

        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">

            <!-- Sidebar user panel (optional) -->
            <div class="user-panel">
                <div class="pull-left image">
                    <img src="/libs/adminLTE/dist/img/face.png" class="img-circle" alt="User Image">
                </div>
                {{--<div class="pull-left info">--}}
                    {{--<p>{{ Auth::user()->name }}</p>--}}
                    {{--<!-- Status -->--}}
                    {{--<a href="#"><i class="fa fa-user"></i> Website Admin</a>--}}
                {{--</div>--}}
            </div>

            <!-- search form (Optional) -->
            {{--<form action="#" method="get" class="sidebar-form">--}}
                {{--<div class="input-group">--}}
                    {{--<input type="text" name="q" class="form-control" placeholder="Search...">--}}
              {{--<span class="input-group-btn">--}}
                {{--<button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i></button>--}}
              {{--</span>--}}
                {{--</div>--}}
            {{--</form>--}}
            <!-- /.search form -->

            <!-- Sidebar Menu -->
            <ul class="sidebar-menu">
                <li class="header">HEADER</li>
                <!-- Optionally, you can add icons to the links -->
                <li class="active treeview">
                    <a href="#"><i class="fa fa-files-o"></i> <span>Contents</span> <i class="fa fa-angle-left pull-right"></i></a>
                    <ul class="treeview-menu">
                        <li><a href="/">Email</a></li>
                        <li><a href="/insert">Insert</a></li>
                        {{--<li><a href="/admin/dashboard/movies">Movies</a></li>--}}
                        {{--<li><a href="/admin/dashboard/timeline">Timeline</a></li>--}}
                        {{--<li><a href="/admin/dashboard/banner">Banner</a></li>--}}
                        {{--<li><a href="/admin/video">Upload Video</a></li>--}}
                        {{--@if( \Auth::user()->role == 'admin')--}}
                             {{--<li><a href="/admin/dashboard/users">Users</a></li>--}}
                        {{--@endif--}}
                    </ul>
                </li>
            </ul><!-- /.sidebar-menu -->
        </section>
        <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">

            @yield('content-header')

        </section>

        <!-- Main content -->
        <section class="content">


            @if (count($errors) > 0)
                <div class="alert alert-danger" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($messages = Session::get('messages'))
                <div class="alert alert-info" role="alert">
                    <ul>
                        @foreach ($messages as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

                @yield('content')
                @yield('content2')

        </section><!-- /.content -->
    </div><!-- /.content-wrapper -->

    <!-- Main Footer -->
    <footer class="main-footer">
        <!-- To the right -->
        <div class="pull-right hidden-xs">
            Anything you want
        </div>
        <!-- Default to the left -->
        <strong>Copyright &copy; 2018 <a href="//news.dev"><b>Phishing Generator</b></a></strong> All rights reserved.
    </footer>

</div><!-- ./wrapper -->


@yield('JS')

        <!-- Optionally, you can add Slimscroll and FastClick plugins.
         Both of these plugins are recommended to enhance the
         user experience. Slimscroll is required when using the
         fixed layout. -->
</body>
</html>
