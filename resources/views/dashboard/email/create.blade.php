@extends('forms.add')

@section('content-header')

    <h1>
        Phishing
        <small>Create a new phishing email</small>
    </h1>

@stop

@section('controls')


    @include('forms.controls.option', ['id' => 'attack_type','values'=>$attack_types ,'label' => 'Attack Type', 'defaultValue' => null])
    @include('forms.controls.option', ['id' => 'organisation_type','values'=>$organ_types ,'label' => 'Organisation', 'defaultValue' => null])
    @include('forms.controls.option', ['id' => 'company','values'=>$companies ,'label' => 'Company', 'defaultValue' => null])
    @include('forms.controls.option', ['id' => 'topic','values'=>$topics ,'label' => 'Topic', 'defaultValue' => null])
    {{--@include('forms.controls.checkbox', ['id' => 'hasname', 'label' => 'Havine Receiver Name', 'defaultValue' => 1])--}}
    @include('forms.controls.button', ['id' => 'generate', 'label' => 'generate', 'defaultValue' => 'Generate'])

    @include('forms.controls.text', ['id' => 'subjectt', 'label' => 'Subject', 'defaultValue' => null])
    @include('forms.controls.richtext', ['id' => 'mainmessage', 'label' => 'Main Message', 'defaultValue' => null])
       <script>
        $('#organisation_type').on('click',function () {
            $.ajax({
                url: 'company?type='+ $('#organisation_type').val(),
                method: 'GET'
            }).done(function (data) {
                $('#company').find('option').remove();
                for(d in data){
                    $('#company').append($("<option></option>")
                        .attr("value",d)
                        .text(d));
                }
            });
        });

        $('#company').on('click',function () {
            $.ajax({
                url: 'topic?company='+ $('#company').val(),
                method: 'GET'
            }).done(function (data) {
                $('#topic').find('option').remove();
                for(d in data){
                    $('#topic').append($("<option></option>")
                        .attr("value",d)
                        .text(d));
                }
            });
        });
        $('#generate').on('click',function () {
            $.ajax({
                url: 'generate?company='+ $('#company').val()+'&type='+$('#attack_type').val()+'&topic='+$('#topic').val(),
                method: 'GET'
            }).done(function (data) {
                $('#subjectt').val(data.subject);
                CKEDITOR.instances["mainmessage"].setData(data.res);
            });
        });

    </script>
@stop