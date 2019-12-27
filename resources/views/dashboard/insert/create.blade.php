@extends('forms.create')

@section('content-header')

    <h1>
        Phishing
        <small>Insert a phishing email</small>
    </h1>

@stop

@section('controls')

    @include('forms.controls.text', ['id' => 'id', 'label' => 'ID', 'defaultValue' => null])
    @include('forms.controls.option', ['id' => 'attack_type','values'=>$attack_types ,'label' => 'Attack Type', 'defaultValue' => null])
    @include('forms.controls.option', ['id' => 'organisation_type','values'=>$organ_types ,'label' => 'Organisation', 'defaultValue' => null])
    @include('forms.controls.autocomplete', ['id' => 'company', 'label' => 'Company', 'items' => [], 'type' => '/companynames'])
    @include('forms.controls.autocomplete', ['id' => 'topic', 'label' => 'Topic', 'items' => [], 'type' => '/topicnames'])


    @include('forms.controls.text', ['id' => 'subjectt', 'label' => 'Subject', 'defaultValue' => null])
    @include('forms.controls.text', ['id' => 'greeting','label' => 'Greeting', 'defaultValue' => null])
    @include('forms.controls.text', ['id' => 'apology', 'label' => 'Apology', 'defaultValue' => null])
    @include('forms.controls.text', ['id' => 'problem', 'label' => 'Problem', 'defaultValue' => null])
    @include('forms.controls.text', ['id' => 'solution','label' => 'Solution', 'defaultValue' => null])
    @include('forms.controls.text', ['id' => 'linkindicator', 'label' => 'Link Indicator', 'defaultValue' => null])
    @include('forms.controls.text', ['id' => 'note', 'label' => 'Note', 'defaultValue' => null])
    @include('forms.controls.text', ['id' => 'signature', 'label' => 'Signature', 'defaultValue' => null])


@stop